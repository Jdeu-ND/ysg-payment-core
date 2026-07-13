<?php

declare(strict_types=1);

namespace Ysg\PaymentCore\DTOs;

final readonly class PaymentRequest
{
    /**
     * @param array<string, mixed> $metadata
     * @param array<string, mixed> $providerOptions
     */
    public function __construct(
        public Money $money,
        public Payer $payer,
        public string $reference,
        public string $description,
        public array $metadata = [],
        public array $providerOptions = [],
    ) {}
}
