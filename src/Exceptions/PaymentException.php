<?php

declare(strict_types=1);

namespace Ysg\PaymentCore\Exceptions;

use RuntimeException;
use Throwable;

abstract class PaymentException extends RuntimeException
{
    public function __construct(string $message = '', int $code = 0, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}