<?php

declare(strict_types=1);

namespace Showcase\Fulfillment\DTO;

final class FulfillmentResult
{
    public function __construct(
        public readonly string $orderId,
        public readonly string $reference,
        public readonly bool $replayed = false
    ) {
    }

    public function asReplay(): self
    {
        return new self($this->orderId, $this->reference, true);
    }
}
