<?php

declare(strict_types=1);

/**
 * Logmoth agent traces check.
 *
 * Offline (fake transport, synthetic data, no network, no live settings):
 *   php tests/logmoth_agent_traces_check.php
 *
 * Live (developer only, sends one fixed harmless sample trace):
 *   LOGMOTH_INSTANCE_URL=https://YOUR-INSTANCE.logmoth.sh LOGMOTH_INGEST_KEY=... php tests/logmoth_agent_traces_check.php --live
 *
 * Optional live lookup (separate read-scoped key, never the ingest key):
 *   LOGMOTH_READ_KEY=... php tests/logmoth_agent_traces_check.php --live
 *
 * The read key and the query endpoint live only in this check file, never in
 * the application code.
 */

require_once __DIR__ . '/../app/Services/Observability/LogmothTracer.php';

use App\Services\Observability\LogmothTracer;

const LOGMOTH_CHECK_NAMESPACE = 'agent_traces';
const LOGMOTH_CHECK_ORIGIN = 'https://demo-instance.logmoth.sh';
const LOGMOTH_CHECK_FAKE_INGEST_KEY = 'lm_test_ingest_key_not_real_0000';
const LOGMOTH_CHECK_FAKE_READ_KEY = 'lm_test_read_key_not_real_0000';
const LOGMOTH_CHECK_SAMPLE_PROMPT = 'What is 2 + 2? Reply with one number.';
const LOGMOTH_CHECK_SAMPLE_RESPONSE = '4';

final class LogmothCheckFailure extends RuntimeException
{
}

function logmoth_assert(bool $condition, string $message): void
{
    if (! $condition) {
        throw new LogmothCheckFailure($message);
    }

    $GLOBALS['logmoth_assertions'] = ($GLOBALS['logmoth_assertions'] ?? 0) + 1;
}

function logmoth_env(string $name): ?string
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

/**
 * Query one trace by request_id using a read-scoped key. The origin is
 * validated with the helper so writes and queries use the same exact origin.
 *
 * @param  array<int, string>  $payloads
 * @return array{ok: bool, status: int, events: array<int, mixed>, error: ?string}
 */
function logmoth_query_by_request_id(
    string $origin,
    string $readKey,
    string $requestId,
    callable $transport,
    array $payloads = ['trace'],
    ?callable $sleeper = null
): array {
    $validOrigin = LogmothTracer::validateOrigin($origin);

    if ($validOrigin === null) {
        return ['ok' => false, 'status' => 0, 'events' => [], 'error' => 'invalid_origin'];
    }

    if ($readKey === '' || preg_match('/[\s\x00-\x1f\x7f]/', $readKey) === 1) {
        return ['ok' => false, 'status' => 0, 'events' => [], 'error' => 'invalid_read_key'];
    }

    if ($requestId === '') {
        return ['ok' => false, 'status' => 0, 'events' => [], 'error' => 'missing_request_id'];
    }

    $body = json_encode([
        'where' => [['attr' => 'request_id', 'eq' => $requestId]],
        'include' => ['attrs' => '*', 'payloads' => array_values($payloads)],
        'page_size' => 5,
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

    if (! is_string($body)) {
        return ['ok' => false, 'status' => 0, 'events' => [], 'error' => 'encode_error'];
    }

    $url = $validOrigin.'/v1/ns/'.LOGMOTH_CHECK_NAMESPACE.'/query';
    $headers = [
        'Authorization: Bearer '.$readKey,
        'Content-Type: application/json',
        'Accept: application/json',
    ];
    $sleeper ??= function (float $seconds): void {
        if ($seconds > 0) {
            usleep((int) round($seconds * 1_000_000));
        }
    };

    $deadline = microtime(true) + 30.0;
    $attempts = 0;
    $lastError = 'not_sent';
    $maxAttempts = 4;

    while ($attempts < $maxAttempts) {
        $attempts++;

        try {
            $response = $transport('POST', $url, $headers, $body, 15.0);
        } catch (Throwable) {
            $response = ['status' => 0, 'headers' => [], 'body' => '', 'error' => 'transport_exception'];
        }

        if (! is_array($response)) {
            $response = ['status' => 0, 'headers' => [], 'body' => '', 'error' => 'transport_response'];
        }

        $status = (int) ($response['status'] ?? 0);

        if ($status === 200) {
            $decoded = json_decode((string) ($response['body'] ?? ''), true);

            if (! is_array($decoded) || ! isset($decoded['events']) || ! is_array($decoded['events'])) {
                $lastError = 'malformed_response';
            } else {
                return ['ok' => true, 'status' => 200, 'events' => array_values($decoded['events']), 'error' => null];
            }
        } elseif ($status === 404) {
            // Namespace or event not indexed yet.
            return ['ok' => true, 'status' => 404, 'events' => [], 'error' => null];
        } elseif ($status === 0 || $status === 408 || $status === 429 || in_array($status, [500, 502, 503, 504], true)) {
            $lastError = $status === 0 ? 'transport_error' : 'http_'.$status;
        } else {
            return ['ok' => false, 'status' => $status, 'events' => [], 'error' => 'http_'.$status];
        }

        if ($attempts >= $maxAttempts) {
            break;
        }

        $delay = logmoth_retry_delay($attempts - 1, logmoth_retry_after($response['headers'] ?? []));

        if (microtime(true) + $delay > $deadline) {
            $lastError = 'deadline_exceeded';
            break;
        }

        $sleeper($delay);
    }

    return ['ok' => false, 'status' => 0, 'events' => [], 'error' => $lastError];
}

/**
 * @param  array<string, mixed>  $headers
 */
function logmoth_retry_after(array $headers): ?float
{
    foreach ($headers as $name => $value) {
        if (strtolower((string) $name) !== 'retry-after') {
            continue;
        }

        $value = is_array($value) ? reset($value) : $value;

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

        return $timestamp === false ? null : max(0.0, (float) $timestamp - microtime(true));
    }

    return null;
}

function logmoth_retry_delay(int $failureIndex, ?float $retryAfter): float
{
    $cap = min(30.0, 0.5 * (2 ** $failureIndex));
    $jitter = random_int(0, max(0, (int) round($cap * 1000))) / 1000;

    return $retryAfter !== null && $retryAfter >= 0 ? max($jitter, $retryAfter) : $jitter;
}

/**
 * Verify a query result against what was sent. Compares opaque event IDs
 * exactly and requires matching request_id and sample payloads.
 *
 * @param  array<int, mixed>  $events
 * @param  array<string, mixed>  $expectedTrace
 * @param  array<string, mixed>|null  $expectedContent
 * @return array{ok: bool, reason: string}
 */
function logmoth_verify_lookup(
    array $events,
    string $expectedEventId,
    string $expectedRequestId,
    array $expectedTrace,
    ?array $expectedContent = null
): array {
    $reason = 'no_matching_event';

    foreach ($events as $event) {
        if (! is_array($event)) {
            continue;
        }

        $attrs = is_array($event['attrs'] ?? null) ? $event['attrs'] : [];
        $payloads = is_array($event['payloads'] ?? null) ? $event['payloads'] : [];
        $eventId = $event['event_id'] ?? null;
        $requestId = $attrs['request_id'] ?? null;

        if ($requestId !== $expectedRequestId) {
            $reason = 'request_id_mismatch';
            continue;
        }

        if (! is_string($eventId) || $eventId !== $expectedEventId) {
            $reason = 'event_id_mismatch';
            continue;
        }

        if (! array_key_exists('trace', $payloads) || $payloads['trace'] !== $expectedTrace) {
            $reason = 'trace_payload_mismatch';
            continue;
        }

        if ($expectedContent !== null) {
            if (! array_key_exists('content', $payloads) || $payloads['content'] !== $expectedContent) {
                $reason = 'content_payload_mismatch';
                continue;
            }
        }

        return ['ok' => true, 'reason' => 'matched'];
    }

    return ['ok' => false, 'reason' => $reason];
}

/**
 * Offline check: fake transport, synthetic data, no live settings, no network.
 */
function logmoth_run_offline(): int
{
    $GLOBALS['logmoth_assertions'] = 0;

    // Never read live settings in offline mode; remove them from this process.
    putenv('LOGMOTH_INSTANCE_URL');
    putenv('LOGMOTH_INGEST_KEY');
    putenv('LOGMOTH_READ_KEY');
    unset(
        $_ENV['LOGMOTH_INSTANCE_URL'], $_ENV['LOGMOTH_INGEST_KEY'], $_ENV['LOGMOTH_READ_KEY'],
        $_SERVER['LOGMOTH_INSTANCE_URL'], $_SERVER['LOGMOTH_INGEST_KEY'], $_SERVER['LOGMOTH_READ_KEY']
    );

    // Origin validation.
    logmoth_assert(LogmothTracer::validateOrigin('https://demo-instance.logmoth.sh') === LOGMOTH_CHECK_ORIGIN, 'valid origin');
    logmoth_assert(LogmothTracer::validateOrigin('https://demo-instance.logmoth.sh/') === LOGMOTH_CHECK_ORIGIN, 'valid origin with trailing slash');
    foreach ([
        'http://demo-instance.logmoth.sh',
        'https://a.b.logmoth.sh',
        'https://demo-instance.logmoth.sh:8443',
        'https://user:pass@demo-instance.logmoth.sh',
        'https://demo-instance.logmoth.sh/path',
        'https://demo-instance.logmoth.sh?x=1',
        'https://logmoth.com',
    ] as $badOrigin) {
        logmoth_assert(LogmothTracer::validateOrigin($badOrigin) === null, 'reject invalid origin '.$badOrigin);
    }

    // No config: no send.
    $noConfigRequests = [];
    $noConfigTransport = function (string $method, string $url, array $headers, ?string $body, float $timeout) use (&$noConfigRequests): array {
        $noConfigRequests[] = compact('method', 'url', 'headers', 'body', 'timeout');
        return ['status' => 200, 'headers' => [], 'body' => '{"accepted":1,"events":[{"event_id":"x"}]}', 'error' => null];
    };
    $disabled = new LogmothTracer(null, null, $noConfigTransport, static function (float $seconds): void {});
    logmoth_assert($disabled->record('fx.usd_mxn.fetch', 'ok', 1.0, ['step' => 'fx_rate_lookup']) === null, 'disabled tracer returns no request_id');
    $disabled->flush(1.0);
    logmoth_assert($noConfigRequests === [], 'no send without config');

    LogmothTracer::resetShared();
    $envTracer = LogmothTracer::fromEnvironment();
    logmoth_assert(! $envTracer->isEnabled(), 'empty environment means disabled');
    logmoth_assert(LogmothTracer::trace('fx.usd_mxn.fetch', 'ok', 1.0, ['step' => 'fx_rate_lookup']) === null, 'static trace disabled without config');
    $envTracer->flush(1.0);
    logmoth_assert($noConfigRequests === [], 'no send without environment config');

    // Two-event batch with a simulated 429 then accepted 200.
    $requests = [];
    $sleeps = [];
    $fakeTransport = function (string $method, string $url, array $headers, ?string $body, float $timeout) use (&$requests): array {
        $requests[] = compact('method', 'url', 'headers', 'body', 'timeout');

        if (str_contains($url, '/events:batch')) {
            $batchAttempts = count(array_filter($requests, static fn (array $r): bool => str_contains($r['url'], '/events:batch')));

            if ($batchAttempts === 1) {
                return ['status' => 429, 'headers' => ['Retry-After' => '1'], 'body' => '{"error":"busy"}', 'error' => null];
            }

            $lines = array_values(array_filter(explode("\n", (string) $body), static fn (string $line): bool => trim($line) !== ''));
            $events = [];

            foreach ($lines as $index => $line) {
                $events[] = ['event_id' => 'evt_fake_'.($index + 1), 'committed_at' => '2026-12-18T00:00:00Z', 'duplicate' => false];
            }

            return ['status' => 200, 'headers' => [], 'body' => json_encode(['accepted' => count($lines), 'events' => $events]), 'error' => null];
        }

        return ['status' => 404, 'headers' => [], 'body' => '', 'error' => null];
    };

    $sleeper = static function (float $seconds) use (&$sleeps): void {
        $sleeps[] = $seconds;
    };

    $tracer = new LogmothTracer(LOGMOTH_CHECK_ORIGIN, LOGMOTH_CHECK_FAKE_INGEST_KEY, $fakeTransport, $sleeper);

    $requestIdOne = LogmothTracer::uuid4();
    $requestIdTwo = LogmothTracer::uuid4();
    $traceOne = ['step' => 'fx_rate_lookup', 'summary' => 'Fetch USD/MXN rate from dolarapi.com', 'provider' => 'dolarapi.com'];
    $traceTwo = ['step' => 'fx_rate_lookup', 'summary' => 'Fetch USD/MXN rate failed', 'provider' => 'dolarapi.com'];
    $sensitiveMarker = 'offline-sensitive-marker-never-sent';
    $reviewedContent = ['prompt' => $sensitiveMarker, 'response' => $sensitiveMarker];

    logmoth_assert($tracer->record('fx.usd_mxn.fetch', 'ok', 42.5, $traceOne, null, false, $requestIdOne) === $requestIdOne, 'first record returns request_id');
    logmoth_assert($tracer->record('fx.usd_mxn.fetch', 'error', 7.25, $traceTwo, $reviewedContent, false, $requestIdTwo) === $requestIdTwo, 'second record returns request_id');
    logmoth_assert($tracer->stats()['queued_events'] === 2, 'two events queued before flush');

    $flushResults = $tracer->flush(10.0);

    logmoth_assert(count($requests) === 2, 'two HTTP attempts: a 429 and a retry');
    foreach ($requests as $request) {
        logmoth_assert($request['method'] === 'POST', 'ingest uses POST');
        logmoth_assert($request['url'] === LOGMOTH_CHECK_ORIGIN.'/v1/ns/agent_traces/events:batch', 'events:batch path');
        logmoth_assert(in_array('Authorization: Bearer '.LOGMOTH_CHECK_FAKE_INGEST_KEY, $request['headers'], true), 'Bearer authorization header');
        logmoth_assert(in_array('Content-Type: application/x-ndjson', $request['headers'], true), 'ndjson content type');
        logmoth_assert(is_float($request['timeout']) || is_int($request['timeout']), 'timeout set');
        logmoth_assert($request['timeout'] > 0, 'timeout positive');
    }

    logmoth_assert($requests[0]['body'] === $requests[1]['body'], 'retry sends identical NDJSON bytes');
    logmoth_assert($requests[0]['headers'] === $requests[1]['headers'], 'retry sends identical headers');
    logmoth_assert(count($sleeps) === 1 && $sleeps[0] >= 1.0, '429 honors Retry-After');

    $body = (string) $requests[1]['body'];
    logmoth_assert(str_ends_with($body, "\n"), 'NDJSON batch ends with newline');
    logmoth_assert(! str_contains($body, $sensitiveMarker), 'no unapproved content in batch');
    logmoth_assert(! str_contains($body, LOGMOTH_CHECK_FAKE_INGEST_KEY), 'ingest key not in body');
    logmoth_assert(! str_contains($body, LOGMOTH_CHECK_FAKE_READ_KEY), 'read key not in body');

    $lines = explode("\n", rtrim($body, "\n"));
    logmoth_assert(count($lines) === 2, 'batch has two NDJSON lines');

    $events = [];

    foreach ($lines as $line) {
        $decoded = json_decode($line, true);
        logmoth_assert(is_array($decoded), 'line is valid JSON');
        $events[] = $decoded;
    }

    $expectedRequestIds = [$requestIdOne, $requestIdTwo];
    $expectedTraces = [$traceOne, $traceTwo];
    $expectedDurations = [42.5, 7.25];

    foreach ($events as $index => $event) {
        logmoth_assert(isset($event['ts']) && is_string($event['ts']) && preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?Z$/', $event['ts']) === 1, 'ts is RFC 3339');
        logmoth_assert(isset($event['idempotency_key']) && is_string($event['idempotency_key']) && $event['idempotency_key'] !== '' && strlen($event['idempotency_key']) <= 128, 'idempotency_key present');
        logmoth_assert(isset($event['attrs']['request_id']) && $event['attrs']['request_id'] === $expectedRequestIds[$index], 'attrs.request_id present');
        logmoth_assert(isset($event['attrs']['operation']) && is_string($event['attrs']['operation']), 'attrs.operation is a string');
        logmoth_assert(isset($event['attrs']['status']) && is_string($event['attrs']['status']), 'attrs.status is a string');
        logmoth_assert(isset($event['attrs']['duration_ms']) && (is_int($event['attrs']['duration_ms']) || is_float($event['attrs']['duration_ms'])), 'attrs.duration_ms is numeric');
        logmoth_assert(abs($event['attrs']['duration_ms'] - $expectedDurations[$index]) < 0.001, 'duration_ms value kept');
        logmoth_assert(isset($event['payloads']['trace']) && $event['payloads']['trace'] === $expectedTraces[$index], 'payloads.trace present and matches');
        logmoth_assert(! array_key_exists('content', $event['payloads']), 'content excluded without explicit opt-in');
    }

    logmoth_assert($events[0]['idempotency_key'] !== $events[1]['idempotency_key'], 'idempotency_key values are distinct');
    logmoth_assert($events[0]['attrs']['request_id'] !== $events[1]['attrs']['request_id'], 'request_id values are distinct');

    logmoth_assert(count($flushResults) === 1 && $flushResults[0]['status'] === 'delivered', 'batch delivered');
    logmoth_assert($flushResults[0]['accepted'] === 2, 'receipt accepted two events');
    logmoth_assert($flushResults[0]['event_ids'] === ['evt_fake_1', 'evt_fake_2'], 'receipt event_ids in line order');
    logmoth_assert($flushResults[0]['request_ids'] === [$requestIdOne, $requestIdTwo], 'receipt request_ids match');
    $stats = $tracer->stats();
    logmoth_assert($stats['delivered_events'] === 2, 'stats delivered two events');
    logmoth_assert($stats['retries'] === 1, 'stats counted one retry');
    logmoth_assert($stats['sent_attempts'] === 2, 'stats counted two attempts');
    logmoth_assert($stats['queued_events'] === 0 && $stats['dropped_events'] === 0 && $stats['failed_events'] === 0, 'stats clean after flush');

    // Explicit opt-in sends reviewed, sanitized content through a separate input.
    $contentRequests = [];
    $contentTransport = function (string $method, string $url, array $headers, ?string $body, float $timeout) use (&$contentRequests): array {
        $contentRequests[] = $body;
        return ['status' => 200, 'headers' => [], 'body' => '{"accepted":1,"events":[{"event_id":"evt_content_1"}]}', 'error' => null];
    };
    $contentTracer = new LogmothTracer(LOGMOTH_CHECK_ORIGIN, LOGMOTH_CHECK_FAKE_INGEST_KEY, $contentTransport, static function (float $seconds): void {});
    $sampleContent = ['prompt' => LOGMOTH_CHECK_SAMPLE_PROMPT, 'response' => LOGMOTH_CHECK_SAMPLE_RESPONSE];
    $sampleTrace = ['step' => 'demo_completion', 'summary' => 'Fixed harmless sample prompt and response'];
    $contentTracer->record('demo.completion', 'ok', 1.0, $sampleTrace, $sampleContent, true, LogmothTracer::uuid4(), 'logmoth-demo');
    $contentTracer->flush(5.0);
    logmoth_assert(count($contentRequests) === 1 && is_string($contentRequests[0]), 'opt-in batch sent');
    $contentEvent = json_decode(trim((string) $contentRequests[0]), true);
    logmoth_assert(is_array($contentEvent) && ($contentEvent['payloads']['content'] ?? null) === $sampleContent, 'opt-in content included');
    logmoth_assert(is_array($contentEvent) && ($contentEvent['payloads']['trace'] ?? null) === $sampleTrace, 'trace kept with opt-in content');

    // Simulated read query: matching result.
    $queryRequests = [];
    $matchingEvents = [[
        'event_id' => 'evt_fake_1',
        'ts' => $events[0]['ts'],
        'attrs' => $events[0]['attrs'],
        'payloads' => ['trace' => $traceOne],
    ]];
    $matchingQueryTransport = function (string $method, string $url, array $headers, ?string $body, float $timeout) use (&$queryRequests, $matchingEvents): array {
        $queryRequests[] = compact('method', 'url', 'headers', 'body', 'timeout');
        return ['status' => 200, 'headers' => [], 'body' => json_encode(['events' => $matchingEvents]), 'error' => null];
    };

    $matchingResult = logmoth_query_by_request_id(
        LOGMOTH_CHECK_ORIGIN,
        LOGMOTH_CHECK_FAKE_READ_KEY,
        $requestIdOne,
        $matchingQueryTransport,
        ['trace'],
        static function (float $seconds): void {}
    );

    logmoth_assert(count($queryRequests) === 1, 'one simulated query request');
    logmoth_assert($queryRequests[0]['method'] === 'POST', 'query uses POST');
    logmoth_assert($queryRequests[0]['url'] === LOGMOTH_CHECK_ORIGIN.'/v1/ns/agent_traces/query', 'query endpoint path');
    logmoth_assert(in_array('Authorization: Bearer '.LOGMOTH_CHECK_FAKE_READ_KEY, $queryRequests[0]['headers'], true), 'query uses read key');
    logmoth_assert(in_array('Content-Type: application/json', $queryRequests[0]['headers'], true), 'query content type');
    logmoth_assert(! in_array('Authorization: Bearer '.LOGMOTH_CHECK_FAKE_INGEST_KEY, $queryRequests[0]['headers'], true), 'query never uses ingest key');
    logmoth_assert($queryRequests[0]['body'] === json_encode([
        'where' => [['attr' => 'request_id', 'eq' => $requestIdOne]],
        'include' => ['attrs' => '*', 'payloads' => ['trace']],
        'page_size' => 5,
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), 'query body has the pinned shape');
    logmoth_assert($matchingResult['ok'] === true && count($matchingResult['events']) === 1, 'simulated matching query returns events');

    $verified = logmoth_verify_lookup($matchingResult['events'], 'evt_fake_1', $requestIdOne, $traceOne);
    logmoth_assert($verified['ok'] === true && $verified['reason'] === 'matched', 'matching query result is verified');

    // Simulated read query: mismatched results.
    $mismatchedEvents = [[
        'event_id' => 'evt_other',
        'ts' => $events[0]['ts'],
        'attrs' => $events[0]['attrs'],
        'payloads' => ['trace' => $traceOne],
    ]];
    $mismatchVerify = logmoth_verify_lookup($mismatchedEvents, 'evt_fake_1', $requestIdOne, $traceOne);
    logmoth_assert($mismatchVerify['ok'] === false && $mismatchVerify['reason'] === 'event_id_mismatch', 'mismatched event_id rejected');

    $wrongRequestIdEvents = $mismatchedEvents;
    $wrongRequestIdEvents[0]['event_id'] = 'evt_fake_1';
    $wrongRequestIdEvents[0]['attrs']['request_id'] = LogmothTracer::uuid4();
    $wrongRequestIdVerify = logmoth_verify_lookup($wrongRequestIdEvents, 'evt_fake_1', $requestIdOne, $traceOne);
    logmoth_assert($wrongRequestIdVerify['ok'] === false, 'mismatched request_id rejected');

    $wrongTraceVerify = logmoth_verify_lookup($matchingEvents, 'evt_fake_1', $requestIdOne, ['step' => 'different']);
    logmoth_assert($wrongTraceVerify['ok'] === false && $wrongTraceVerify['reason'] === 'trace_payload_mismatch', 'mismatched trace payload rejected');

    $mismatchQueryTransport = function (string $method, string $url, array $headers, ?string $body, float $timeout) use ($mismatchedEvents): array {
        return ['status' => 200, 'headers' => [], 'body' => json_encode(['events' => $mismatchedEvents]), 'error' => null];
    };
    $mismatchResult = logmoth_query_by_request_id(
        LOGMOTH_CHECK_ORIGIN,
        LOGMOTH_CHECK_FAKE_READ_KEY,
        $requestIdOne,
        $mismatchQueryTransport,
        ['trace'],
        static function (float $seconds): void {}
    );
    logmoth_assert($mismatchResult['ok'] === true, 'mismatched query response parsed');
    logmoth_assert(logmoth_verify_lookup($mismatchResult['events'], 'evt_fake_1', $requestIdOne, $traceOne)['ok'] === false, 'mismatched query result is not verified');

    // Read access stays out of the application helper.
    $helperSource = (string) file_get_contents(__DIR__.'/../app/Services/Observability/LogmothTracer.php');
    logmoth_assert(! str_contains($helperSource, 'LOGMOTH_READ_KEY'), 'app helper has no read key usage');
    logmoth_assert(! str_contains($helperSource, '/query'), 'app helper has no query endpoint');

    $count = (int) $GLOBALS['logmoth_assertions'];
    echo "Offline Logmoth trace check passed ({$count} assertions, fake transport, synthetic data, no network).\n";

    return 0;
}

/**
 * Live transport for the developer's local run. HTTPS verified, no redirects,
 * bounded timeouts.
 *
 * @param  array<int, string>  $headers
 * @return array{status: int, headers: array<string, string>, body: string, error: ?string}
 */
function logmoth_live_transport(string $method, string $url, array $headers, ?string $body, float $timeoutSeconds): array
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
            CURLOPT_CONNECTTIMEOUT_MS => 3000,
            CURLOPT_TIMEOUT_MS => (int) round($timeoutSeconds * 1000),
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
            CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTPS,
            CURLOPT_HEADERFUNCTION => static function ($handle, string $line) use (&$responseHeaders): int {
                $position = strpos($line, ':');

                if ($position !== false) {
                    $name = strtolower(trim(substr($line, 0, $position)));

                    if ($name !== '') {
                        $responseHeaders[$name] = trim(substr($line, $position + 1));
                    }
                }

                return strlen($line);
            },
        ]);

        if ($body !== null) {
            curl_setopt($curl, CURLOPT_POSTFIELDS, $body);
        }

        $raw = curl_exec($curl);
        $status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        $errno = curl_errno($curl);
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
        'ssl' => ['verify_peer' => true, 'verify_peer_name' => true],
    ]);

    $raw = @file_get_contents($url, false, $context);

    if ($raw === false) {
        return ['status' => 0, 'headers' => [], 'body' => '', 'error' => 'transport_error'];
    }

    $status = 0;
    $responseHeaders = [];

    foreach (isset($http_response_header) && is_array($http_response_header) ? $http_response_header : [] as $line) {
        if (preg_match('#^HTTP/\S+\s+(\d{3})#', (string) $line, $match) === 1) {
            $status = (int) $match[1];
            $responseHeaders = [];
            continue;
        }

        $position = strpos((string) $line, ':');

        if ($position !== false) {
            $responseHeaders[strtolower(trim(substr((string) $line, 0, $position)))] = trim(substr((string) $line, $position + 1));
        }
    }

    return ['status' => $status, 'headers' => $responseHeaders, 'body' => (string) $raw, 'error' => null];
}

/**
 * Live check for the developer. Sends one fixed harmless sample trace and, if
 * LOGMOTH_READ_KEY is set locally, queries it back with the read key.
 */
function logmoth_run_live(): int
{
    $instanceUrl = logmoth_env('LOGMOTH_INSTANCE_URL');
    $ingestKey = logmoth_env('LOGMOTH_INGEST_KEY');

    if ($instanceUrl === null || LogmothTracer::validateOrigin($instanceUrl) === null) {
        fwrite(STDERR, "Set LOGMOTH_INSTANCE_URL to your HTTPS instance origin (https://YOUR-INSTANCE.logmoth.sh). Nothing was sent.\n");
        return 2;
    }

    if ($ingestKey === null) {
        fwrite(STDERR, "Set LOGMOTH_INGEST_KEY to your ingest-scoped key. Nothing was sent.\n");
        return 2;
    }

    $origin = (string) LogmothTracer::validateOrigin($instanceUrl);
    $requestId = LogmothTracer::uuid4();
    $trace = [
        'step' => 'demo_completion',
        'summary' => 'Fixed harmless sample prompt and response',
        'prompt_bytes' => strlen(LOGMOTH_CHECK_SAMPLE_PROMPT),
        'response_bytes' => strlen(LOGMOTH_CHECK_SAMPLE_RESPONSE),
    ];
    $content = [
        'prompt' => LOGMOTH_CHECK_SAMPLE_PROMPT,
        'response' => LOGMOTH_CHECK_SAMPLE_RESPONSE,
    ];

    // The live demo does not call a model: it records one fixed synthetic step
    // with a measured numeric duration.
    $demoStartedAt = hrtime(true);
    $durationMs = max(0.01, round((hrtime(true) - $demoStartedAt) / 1_000_000, 2));

    $tracer = new LogmothTracer($origin, $ingestKey, 'logmoth_live_transport');
    $tracer->record('demo.completion', 'ok', $durationMs, $trace, $content, true, $requestId, 'logmoth-demo');
    $results = $tracer->close(30.0);

    if ($results === [] || ($results[0]['status'] ?? 'failed') !== 'delivered') {
        $reason = $results[0]['reason'] ?? 'no_receipt';
        fwrite(STDERR, "Live write failed: {$reason}. No ingest key or payload was printed.\n");
        return 1;
    }

    $receipt = $results[0];
    $eventId = $receipt['event_ids'][0] ?? '';

    if ($receipt['accepted'] !== 1 || count($receipt['event_ids']) !== 1 || ! is_string($eventId) || $eventId === '') {
        fwrite(STDERR, "Live write returned an unexpected receipt. Not verified.\n");
        return 1;
    }

    echo "Live write delivered.\n";
    echo "request_id: {$requestId}\n";
    echo "event_id: {$eventId}\n";
    echo "accepted: 1 (attempts: ".(int) ($receipt['attempts'] ?? 1).")\n";

    $readKey = logmoth_env('LOGMOTH_READ_KEY');

    if ($readKey === null) {
        echo "Mode: write-only (LOGMOTH_READ_KEY is not set locally; trace not retrieved).\n";
        echo "Lookup SQL for the instance UI:\n";
        echo "SELECT *, payloads.trace FROM agent_traces WHERE request_id = '{$requestId}' LIMIT 5\n";

        return 0;
    }

    if ($readKey === $ingestKey) {
        fwrite(STDERR, "LOGMOTH_READ_KEY must be a separate read-scoped key, not the ingest key. Query skipped.\n");
        return 1;
    }

    $match = ['ok' => false, 'reason' => 'not_queried'];
    $lastQueryError = null;

    for ($poll = 0; $poll < 5; $poll++) {
        $queryResult = logmoth_query_by_request_id(
            $origin,
            $readKey,
            $requestId,
            'logmoth_live_transport',
            ['trace', 'content']
        );

        if ($queryResult['ok']) {
            $match = logmoth_verify_lookup($queryResult['events'], $eventId, $requestId, $trace, $content);
            $lastQueryError = match ($match['reason']) {
                'no_matching_event' => null,
                default => $match['reason'],
            };

            if ($match['ok']) {
                break;
            }
        } else {
            $lastQueryError = $queryResult['error'];
        }

        if ($poll < 4) {
            sleep(1);
        }
    }

    if ($match['ok']) {
        echo "Verified: query returned matching event_id, request_id and sample payloads (trace and content).\n";
        return 0;
    }

    echo "Mode: write-only (query did not confirm the trace yet; not verified).\n";
    echo "Reason: ".($lastQueryError ?? $match['reason'])."\n";
    echo "Lookup SQL for the instance UI:\n";
    echo "SELECT *, payloads.trace FROM agent_traces WHERE request_id = '{$requestId}' LIMIT 5\n";

    return 1;
}

$mode = $argv[1] ?? '';

try {
    if ($mode === '--live') {
        exit(logmoth_run_live());
    }

    if ($mode !== '') {
        fwrite(STDERR, "Usage: php tests/logmoth_agent_traces_check.php [--live]\n");
        exit(2);
    }

    exit(logmoth_run_offline());
} catch (LogmothCheckFailure $failure) {
    fwrite(STDERR, 'FAIL: '.$failure->getMessage()."\n");
    exit(1);
} catch (Throwable $error) {
    fwrite(STDERR, 'ERROR: '.get_class($error).': '.$error->getMessage()."\n");
    exit(1);
}
