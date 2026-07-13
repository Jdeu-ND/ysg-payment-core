<?php

declare(strict_types=1);

namespace Ysg\PaymentCore\Exceptions;

use Throwable;

final class ProcessorException extends PaymentException
{
    /**
     * @param array<string,mixed> $context
     */
    public function __construct(
        string $message,
        public readonly ?int $httpStatus = null,
        public readonly ?string $providerCode = null,
        public readonly array $context = [],
        ?Throwable $previous = null,
    ) {
        parent::__construct(
            message: $message,
            previous: $previous,
        );
    }
}