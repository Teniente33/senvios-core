<?php

namespace App\Services\Carriers\Engine\Exceptions;

class CarrierApiException extends CarrierEngineException
{
    public function __construct(string $message, public readonly bool $retryable = false, ?\Throwable $previous = null)
    {
        parent::__construct($message, 0, $previous);
    }
}
