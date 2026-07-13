<?php

declare(strict_types=1);

namespace Ysg\PaymentCore\DTOs;

use DateTimeImmutable;

final readonly class AccessToken
{
    public function __construct(
        public string $value,
        public DateTimeImmutable $expiresAt,
    ) {}

    public function isExpired(): bool
    {
        return $this->expiresAt <= new DateTimeImmutable();
    }

    public function expiresIn(): int
    {
        return max(
            0,
            $this->expiresAt->getTimestamp() - (new DateTimeImmutable())->getTimestamp(),
        );
    }
}
