<?php

declare(strict_types=1);

namespace Ysg\PaymentCore\Responses;

use Illuminate\Contracts\Support\Arrayable;
use JsonSerializable;

/**
 * @implements Arrayable<string, mixed>
 */
final readonly class PaymentResponse implements Arrayable, JsonSerializable
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_FAILED = 'failed';
    public const STATUS_CANCELLED = 'cancelled';

    /**
     * @param array<string, mixed> $metadata
     */
    public function __construct(
        public bool $success,
        public string $status,
        public ?string $reference = null,
        public ?string $message = null,
        public array $metadata = [],
    ) {}

    public function pending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function completed(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    public function failed(): bool
    {
        return $this->status === self::STATUS_FAILED;
    }

    public function cancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    /**
     * Returns the provider's primary transaction reference.
     *
     * Falls back to the generic reference if no explicit provider
     * reference has been supplied.
     */
    public function providerReference(): ?string
    {
        $providerReference = $this->metadata['provider_reference'] ?? null;

        return is_string($providerReference) ? $providerReference : $this->reference;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'success' => $this->success,
            'status' => $this->status,
            'reference' => $this->reference,
            'provider_reference' => $this->providerReference(),
            'message' => $this->message,
            'metadata' => $this->metadata,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}