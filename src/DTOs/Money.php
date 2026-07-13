<?php

declare(strict_types=1);

namespace Ysg\PaymentCore\DTOs;

final readonly class Money
{
    public function __construct(
        public string $amount,
        public string $currency,
    ) {}
}
