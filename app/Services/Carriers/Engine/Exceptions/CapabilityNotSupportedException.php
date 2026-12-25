<?php

namespace App\Services\Carriers\Engine\Exceptions;

class CapabilityNotSupportedException extends CarrierEngineException
{
    public function __construct(string $provider, string $capability)
    {
        parent::__construct("El proveedor {$provider} no soporta la capacidad '{$capability}'.");
    }
}
