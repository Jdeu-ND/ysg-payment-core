<?php

declare(strict_types=1);

namespace Ysg\PaymentCore\DTOs;

final readonly class Payer
{
    public function __construct(
        public ?string $name = null,
        public ?string $email = null,
        public ?string $phone = null,
    ) {}
}
