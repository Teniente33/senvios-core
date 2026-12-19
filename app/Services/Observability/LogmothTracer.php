<?php

namespace App\Services\Observability;

use DateTimeImmutable;
use DateTimeZone;
use Throwable;

/**
 * Opt-in Logmoth trace helper for server-side calls.
 *
 * Configuration is read from LOGMOTH_INSTANCE_URL and LOGMOTH_INGEST_KEY at
 * server runtime. When either value is missing or invalid, record() does no
 * work and no network call is made.
 *
 * Events are serialized once, queued in memory (bounded by count and bytes),
 * and sent as an NDJSON batch to POST /v1/ns/agent_traces/events:batch. The
 * request path only enqueues; the queue is flushed at shutdown (after the
 * response when fastcgi_finish_request is available) or by calling flush() or
 * close() explicitly from a worker.
 *
 * This file uses only PHP standard library functions so tests can require it
 * without the Laravel application or vendor autoloader. It does not hold read
 * access: never use the read key or the query endpoint from application code.
 */
class LogmothTracer
{
    public const NAMESPACE = 'agent_traces';
    public const MAX_QUEUE_EVENTS = 1000;
    public const MAX_QUEUE_BYTES = 4194304; // 4 MiB
    public const MAX_BATCH_EVENTS = 200;
    public const MAX_BATCH_BYTES = 1048576; // 1 MiB
    public const FLUSH_INTERVAL_SECONDS = 0.25;
    public const MAX_ATTEMPTS = 8;
    public const MAX_DELIVERY_SECONDS = 300.0;
    public const CONNECT_TIMEOUT_SECONDS = 3.0;
    public const REQUEST_TIMEOUT_SECONDS = 15.0;

    private static ?self $shared = null;

    private ?string $origin = null;

    private ?string $ingestKey = null;

    /** @var array<int, array{line: string, bytes: int, request_id: string}> */
    private array $queue = [];

    private int $queuedBytes = 0;

    private ?float $firstQueuedAt = null;

    private bool $shutdownRegistered = false;

    private bool $closed = false;

    /** @var callable */
    private $transport;

    /** @var callable */
    private $sleeper;

    /** @var array<string, int|array<string, int>> */
    private array $stats = [
        'sent_attempts' => 0,
        'retries' => 0,
        'delivered_events' => 0,
        'failed_events' => 0,
        'dropped_events' => 0,
        'drop_reasons' => [],
        'failed_reasons' => [],
    ];

    /**
     * @param  callable|null  $transport  fn(string $method, string $url, array $headers, ?string $body, float $timeout): array{status:int, headers:array<string,string>, body:string, error:?string}
     * @param  callable|null  $sleeper  fn(float $seconds): void
     */
    public function __construct(
        ?string $instanceUrl = null,
        ?string $ingestKey = null,
        ?callable $transport = null,
        ?callable $sleeper = null
    ) {
        $this->transport = $transport ?? function (string $method, string $url, array $headers, ?string $body, float $timeout): array {
            return $this->httpRequest($method, $url, $headers, $body, $timeout);
        };

        $this->sleeper = $sleeper ?? function (float $seconds): void {
            if ($seconds > 0) {
                usleep((int) round($seconds * 1_000_000));
            }
        };

        $origin = self::validateOrigin($instanceUrl);
        $key = is_string($ingestKey) ? trim($ingestKey) : '';

        if ($origin === null || $key === '' || preg_match('/[\s\x00-\x1f\x7f]/', $key) === 1) {
            // Missing or invalid settings: stay disabled, make no network calls.
            return;
        }

        $this->origin = $origin;
        $this->ingestKey = $key;
    }

    /**
     * Build a tracer from server environment at runtime.
     */
    public static function fromEnvironment(): self
    {
        return new self(self::envValue('LOGMOTH_INSTANCE_URL'), self::envValue('LOGMOTH_INGEST_KEY'));
    }

    /**
     * Process-wide tracer used by application code.
     */
    public static function shared(): self
    {
        if (self::$shared === null) {
            self::$shared = self::fromEnvironment();
        }

        return self::$shared;
    }

    public static function resetShared(): void
    {
        self::$shared = null;
    }

    /**
     * Record one trace event through the shared tracer.
     *
     * @param  array<string, mixed>  $trace  safe step summary for payloads.trace
     * @param  array<string, mixed>|null  $sanitizedContent  reviewed, sanitized values; only sent when $captureContent is true
     */
    public static function trace(
        string $operation,
        string $status,
        float|int $durationMs,
        array $trace = [],
        ?array $sanitizedContent = null,
        bool $captureContent = false,
        ?string $requestId = null,
        ?string $model = null
    ): ?string {
        return self::shared()->record($operation, $status, $durationMs, $trace, $sanitizedContent, $captureContent, $requestId, $model);
    }

    /**
     * Validate a Logmoth instance origin: HTTPS, one hostname label under
     * logmoth.sh, no credentials, port, path, query or fragment.
     */
    public static function validateOrigin(?string $url): ?string
    {
        if (! is_string($url)) {
            return null;
        }

        $url = trim($url);

        if ($url === '' || preg_match('/\s/', $url) === 1) {
            return null;
        }

        $parts = parse_url($url);

        if (! is_array($parts)) {
            return null;
        }

        if (($parts['scheme'] ?? null) !== 'https') {
            return null;
        }

        foreach (['user', 'pass', 'port', 'query', 'fragment'] as $forbidden) {
            if (isset($parts[$forbidden])) {
                return null;
            }
        }

        $path = $parts['path'] ?? '';

        if ($path !== '' && $path !== '/') {
            return null;
        }

        $host = strtolower((string) ($parts['host'] ?? ''));

        if (preg_match('/^[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.logmoth\.sh$/', $host) !== 1) {
            return null;
        }

        return 'https://'.$host;
    }

    public function isEnabled(): bool
    {
        return $this->origin !== null && ! $this->closed;
    }

    /**
     * Enqueue one event. Does no network I/O and never throws.
     */
    public function record(
        string $operation,
        string $status,
        float|int $durationMs,
        array $trace = [],
        ?array $sanitizedContent = null,
        bool $captureContent = false,
        ?string $requestId = null,
        ?string $model = null
    ): ?string {
        if ($this->origin === null || $this->closed) {
            return null;
        }

        try {
            $requestId = ($requestId !== null && $requestId !== '') ? $requestId : self::uuid4();

            $attrs = [
                'request_id' => self::shortString($requestId, 128),
                'operation' => self::shortString($operation, 128),
                'status' => self::shortString($status, 64),
                'duration_ms' => round(max(0.0, (float) $durationMs), 2),
            ];

            if ($model !== null && $model !== '') {
                $attrs['model'] = self::shortString($model, 128);
            }

            $payloads = ['trace' => $trace];

            // Full prompt/response content requires explicit caller opt-in.
            if ($captureContent && $sanitizedContent !== null) {
                $payloads['content'] = $sanitizedContent;
            }

            $event = [
                'ts' => (new DateTimeImmutable('now', new DateTimeZone('UTC')))->format('Y-m-d\TH:i:s.v\Z'),
                'idempotency_key' => self::uuid4(),
                'attrs' => $attrs,
                'payloads' => $payloads,
            ];

            $line = json_encode($event, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

            if (! is_string($line) || $line === '') {
                $this->drop('encode_error');
                return null;
            }

            $bytes = strlen($line) + 1;

            if (count($this->queue) >= self::MAX_QUEUE_EVENTS) {
                $this->drop('queue_full');
                return $requestId;
            }

            if ($this->queuedBytes + $bytes > self::MAX_QUEUE_BYTES) {
                $this->drop('queue_bytes_full');
                return $requestId;
            }

            $this->queue[] = [
                'line' => $line,
                'bytes' => $bytes,
                'request_id' => $attrs['request_id'],
            ];
            $this->queuedBytes += $bytes;

            if ($this->firstQueuedAt === null) {
                $this->firstQueuedAt = microtime(true);
            }

            $this->registerShutdownFlush();

            return $requestId;
        } catch (Throwable) {
            $this->drop('record_error');
            return null;
        }
    }

    /**
     * Flush queued events in bounded batches before the deadline. Never throws.
     *
     * @return array<int, array<string, mixed>>
     */
    public function flush(?float $deadlineSeconds = null): array
    {
        $deadlineSeconds ??= self::REQUEST_TIMEOUT_SECONDS;
        $deadline = microtime(true) + max(0.1, $deadlineSeconds);
        $results = [];

        while ($this->queue !== [] && microtime(true) < $deadline) {
            $batch = $this->takeBatch();

            if ($batch === []) {
                break;
            }

            $results[] = $this->deliver($batch, $deadline);
        }

        if ($this->queue === []) {
            $this->firstQueuedAt = null;
        }

        return $results;
    }

    /**
     * Timed flush helper for long-running workers. Call periodically; does
     * nothing until FLUSH_INTERVAL_SECONDS have passed since the first event.
     *
     * @return array<int, array<string, mixed>>
     */
    public function flushIfDue(?float $now = null): array
    {
        if ($this->firstQueuedAt === null) {
            return [];
        }

        if (($now ?? microtime(true)) - $this->firstQueuedAt < self::FLUSH_INTERVAL_SECONDS) {
            return [];
        }

        return $this->flush();
    }

    /**
     * Stop intake, flush within the deadline, and count any remaining events as
     * dropped. Never throws.
     *
     * @return array<int, array<string, mixed>>
     */
    public function close(float $deadlineSeconds = 5.0): array
    {
        if ($this->closed) {
            return [];
        }

        $this->closed = true;
        $results = $this->flush($deadlineSeconds);

        if ($this->queue !== []) {
            $pending = count($this->queue);
            $this->queue = [];
            $this->queuedBytes = 0;
            $this->firstQueuedAt = null;
            $this->stats['dropped_events'] += $pending;
            $this->incrementReason('drop_reasons', 'close_deadline');
        }

        return $results;
    }

    /**
     * Safe counters for diagnostics. Contains no keys, URLs or event content.
     *
     * @return array<string, mixed>
     */
    public function stats(): array
    {
        return [
            'enabled' => $this->isEnabled(),
            'queued_events' => count($this->queue),
            'queued_bytes' => $this->queuedBytes,
            'sent_attempts' => $this->stats['sent_attempts'],
            'retries' => $this->stats['retries'],
            'delivered_events' => $this->stats['delivered_events'],
            'failed_events' => $this->stats['failed_events'],
            'dropped_events' => $this->stats['dropped_events'],
            'drop_reasons' => $this->stats['drop_reasons'],
            'failed_reasons' => $this->stats['failed_reasons'],
        ];
    }

    /**
     * @return array<int, array{line: string, bytes: int, request_id: string}>
     */
    private function takeBatch(): array
    {
        $batch = [];
        $batchBytes = 0;

        while ($this->queue !== []) {
            $next = $this->queue[0];

            if ($batch !== [] && (count($batch) >= self::MAX_BATCH_EVENTS || $batchBytes + $next['bytes'] > self::MAX_BATCH_BYTES)) {
                break;
            }

            array_shift($this->queue);
            $this->queuedBytes -= $next['bytes'];
            $batch[] = $next;
            $batchBytes += $next['bytes'];

            if (count($batch) >= self::MAX_BATCH_EVENTS) {
                break;
            }
        }

        return $batch;
    }

    /**
     * @param  array<int, array{line: string, bytes: int, request_id: string}>  $batch
     * @return array<string, mixed>
     */
    private function deliver(array $batch, float $deadline): array
    {
        $count = count($batch);
        $requestIds = array_column($batch, 'request_id');

        // Serialize once: every retry sends identical NDJSON bytes and keys.
        $body = implode("\n", array_column($batch, 'line'))."\n";
        $url = $this->origin.'/v1/ns/'.self::NAMESPACE.'/events:batch';
        $headers = [
            'Authorization: Bearer '.$this->ingestKey,
            'Content-Type: application/x-ndjson',
            'Accept: application/json',
        ];

        $attempts = 0;
        $reason = 'not_sent';

        while ($attempts < self::MAX_ATTEMPTS) {
            $attempts++;
            $this->stats['sent_attempts']++;

            try {
                $response = ($this->transport)('POST', $url, $headers, $body, self::REQUEST_TIMEOUT_SECONDS);
            } catch (Throwable) {
                $response = ['status' => 0, 'headers' => [], 'body' => '', 'error' => 'transport_exception'];
            }

            if (! is_array($response)) {
                $response = ['status' => 0, 'headers' => [], 'body' => '', 'error' => 'transport_response'];
            }

            $outcome = $this->classify($response, $count);

            if ($outcome['type'] === 'accepted') {
                $this->stats['delivered_events'] += $count;

                return [
                    'status' => 'delivered',
                    'accepted' => $count,
                    'event_ids' => $outcome['event_ids'],
                    'request_ids' => $requestIds,
                    'attempts' => $attempts,
                ];
            }

            $reason = $outcome['reason'];

            if ($outcome['type'] === 'rejected') {
                break;
            }

            if ($attempts >= self::MAX_ATTEMPTS) {
                $reason = 'retries_exhausted';
                break;
            }

            $delay = $this->retryDelay($attempts - 1, $outcome['retry_after'] ?? null);

            if (microtime(true) + $delay > $deadline) {
                $reason = 'deadline_exceeded';
                break;
            }

            $this->stats['retries']++;
            ($this->sleeper)($delay);
        }

        $this->stats['failed_events'] += $count;
        $this->incrementReason('failed_reasons', $reason);

        return [
            'status' => 'failed',
            'accepted' => 0,
            'event_ids' => [],
            'request_ids' => $requestIds,
            'attempts' => $attempts,
            'reason' => $reason,
        ];
    }

    /**
     * @param  array<string, mixed>  $response
     * @return array<string, mixed>
     */
    private function classify(array $response, int $expectedCount): array
    {
        $status = (int) ($response['status'] ?? 0);

        if ($status === 200) {
            $decoded = json_decode((string) ($response['body'] ?? ''), true);

            if (! is_array($decoded) || ! isset($decoded['accepted'], $decoded['events']) || ! is_array($decoded['events'])) {
                return ['type' => 'retryable', 'reason' => 'malformed_200'];
            }

            if ((int) $decoded['accepted'] !== $expectedCount || count($decoded['events']) !== $expectedCount) {
                return ['type' => 'retryable', 'reason' => 'receipt_mismatch'];
            }

            $eventIds = [];

            foreach ($decoded['events'] as $item) {
                if (! is_array($item) || ! isset($item['event_id']) || ! is_string($item['event_id']) || $item['event_id'] === '') {
                    return ['type' => 'retryable', 'reason' => 'malformed_receipt_event'];
                }

                $eventIds[] = $item['event_id'];
            }

            return ['type' => 'accepted', 'event_ids' => $eventIds];
        }

        if ($status === 0 || $status === 408 || $status === 429 || in_array($status, [500, 502, 503, 504], true)) {
            return [
                'type' => 'retryable',
                'reason' => $status === 0 ? 'transport_error' : 'http_'.$status,
                'retry_after' => self::retryAfterSeconds($response['headers'] ?? []),
            ];
        }

        // Redirects, auth errors, validation errors and conflicts are not retried.
        return ['type' => 'rejected', 'reason' => 'http_'.$status];
    }

    /**
     * @param  array<string, mixed>  $headers
     */
    private static function retryAfterSeconds(array $headers): ?float
    {
        $value = null;

        foreach ($headers as $name => $headerValue) {
            if (strtolower((string) $name) === 'retry-after') {
                $value = is_array($headerValue) ? reset($headerValue) : $headerValue;
                break;
            }
        }

        if (! is_string($value) && ! is_numeric($value)) {
            return null;
        }

        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        if (preg_match('/^\d+(?:\.\d+)?$/', $value) === 1) {
            return max(0.0, (float) $value);
        }

        $timestamp = strtotime($value);

        if ($timestamp === false) {
            return null;
        }

        return max(0.0, (float) $timestamp - microtime(true));
    }

    private function retryDelay(int $failureIndex, ?float $retryAfter): float
    {
        $cap = min(30.0, 0.5 * (2 ** $failureIndex));
        $jitter = random_int(0, max(0, (int) round($cap * 1000))) / 1000;

        if ($retryAfter !== null && $retryAfter >= 0) {
            return max($jitter, $retryAfter);
        }

        return $jitter;
    }

    private function registerShutdownFlush(): void
    {
        if ($this->shutdownRegistered) {
            return;
        }

        $this->shutdownRegistered = true;

        register_shutdown_function(function (): void {
            try {
                if (function_exists('fastcgi_finish_request')) {
                    @fastcgi_finish_request();
                }

                $this->close(5.0);
            } catch (Throwable) {
                // Errors in logging must never affect the request lifecycle.
            }
        });
    }

    private function drop(string $reason): void
    {
        $this->stats['dropped_events']++;
        $this->incrementReason('drop_reasons', $reason);
    }

    private function incrementReason(string $bucket, string $reason): void
    {
        $safe = preg_replace('/[^a-z0-9_]+/', '_', strtolower($reason)) ?: 'unknown';
        $current = $this->stats[$bucket][$safe] ?? 0;
        $this->stats[$bucket][$safe] = $current + 1;
    }

    /**
     * @return array{status:int, headers:array<string,string>, body:string, error:?string}
     */
    private function httpRequest(string $method, string $url, array $headers, ?string $body, float $timeoutSeconds): array
    {
        if (function_exists('curl_init')) {
            $curl = curl_init($url);

            if ($curl === false) {
                return ['status' => 0, 'headers' => [], 'body' => '', 'error' => 'curl_init_failed'];
            }

            $responseHeaders = [];

            curl_setopt_array($curl, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CUSTOMREQUEST => $method,
                CURLOPT_HTTPHEADER => $headers,
                CURLOPT_FOLLOWLOCATION => false,
                CURLOPT_MAXREDIRS => 0,
                CURLOPT_CONNECTTIMEOUT_MS => (int) round(self::CONNECT_TIMEOUT_SECONDS * 1000),
                CURLOPT_TIMEOUT_MS => (int) round($timeoutSeconds * 1000),
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
                CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
                CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTPS,
                CURLOPT_HEADERFUNCTION => function ($handle, string $headerLine) use (&$responseHeaders): int {
                    $length = strlen($headerLine);
                    $position = strpos($headerLine, ':');

                    if ($position !== false) {
                        $name = strtolower(trim(substr($headerLine, 0, $position)));
                        $value = trim(substr($headerLine, $position + 1));

                        if ($name !== '') {
                            $responseHeaders[$name] = $value;
                        }
                    }

                    return $length;
                },
            ]);

            if ($body !== null) {
                curl_setopt($curl, CURLOPT_POSTFIELDS, $body);
            }

            $raw = curl_exec($curl);
            $errno = curl_errno($curl);
            $status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
            curl_close($curl);

            if ($raw === false) {
                return ['status' => 0, 'headers' => $responseHeaders, 'body' => '', 'error' => $errno !== 0 ? 'curl_error_'.$errno : 'transport_error'];
            }

            return ['status' => $status, 'headers' => $responseHeaders, 'body' => (string) $raw, 'error' => null];
        }

        $context = stream_context_create([
            'http' => [
                'method' => $method,
                'header' => implode("\r\n", $headers),
                'content' => $body ?? '',
                'timeout' => $timeoutSeconds,
                'ignore_errors' => true,
                'follow_location' => 0,
                'max_redirects' => 1,
            ],
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
            ],
        ]);

        $responseHeaders = [];
        $status = 0;
        $error = null;
        $raw = false;

        set_error_handler(function () use (&$error): bool {
            $error = 'transport_error';
            return true;
        });

        try {
            $raw = file_get_contents($url, false, $context);
            $lines = isset($http_response_header) && is_array($http_response_header) ? $http_response_header : [];

            foreach ($lines as $line) {
                if (preg_match('#^HTTP/\S+\s+(\d{3})#', $line, $match) === 1) {
                    $status = (int) $match[1];
                    $responseHeaders = [];
                    continue;
                }

                $position = strpos((string) $line, ':');

                if ($position !== false) {
                    $name = strtolower(trim(substr((string) $line, 0, $position)));

                    if ($name !== '') {
                        $responseHeaders[$name] = trim(substr((string) $line, $position + 1));
                    }
                }
            }
        } finally {
            restore_error_handler();
        }

        if ($raw === false) {
            return ['status' => 0, 'headers' => $responseHeaders, 'body' => '', 'error' => $error ?? 'transport_error'];
        }

        return ['status' => $status, 'headers' => $responseHeaders, 'body' => (string) $raw, 'error' => null];
    }

    private static function envValue(string $name): ?string
    {
        $value = getenv($name);

        if ($value === false || $value === '') {
            if (isset($_ENV[$name]) && is_string($_ENV[$name]) && $_ENV[$name] !== '') {
                $value = $_ENV[$name];
            } elseif (isset($_SERVER[$name]) && is_string($_SERVER[$name]) && $_SERVER[$name] !== '') {
                $value = $_SERVER[$name];
            }
        }

        return ($value === false || $value === '') ? null : (string) $value;
    }

    private static function shortString(string $value, int $maxBytes): string
    {
        $value = trim((string) preg_replace('/[\x00-\x1f\x7f]+/', ' ', $value));

        if (strlen($value) <= $maxBytes) {
            return $value;
        }

        return function_exists('mb_strcut') ? mb_strcut($value, 0, $maxBytes, 'UTF-8') : substr($value, 0, $maxBytes);
    }

    public static function uuid4(): string
    {
        $bytes = random_bytes(16);
        $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);
        $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));
    }
}
