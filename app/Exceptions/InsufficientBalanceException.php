<?php

namespace App\Exceptions;

use RuntimeException;

class InsufficientBalanceException extends RuntimeException
{
    public function __construct(public readonly float $required, public readonly float $available)
    {
        parent::__construct('Saldo insuficiente en tu cartera. Recarga saldo para continuar.');
    }
}
