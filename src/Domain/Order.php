<?php

declare(strict_types=1);

namespace Showcase\Fulfillment\Domain;

final class Order
{
    public function __construct(
        public readonly string $id,
        private string $status
    ) {
    }

    public function isFulfillable(): bool
    {
        return $this->status === 'paid';
    }

    public function markFulfilled(): void
    {
        if (!$this->isFulfillable()) {
            throw new \LogicException('Order is not fulfillable.');
        }
        $this->status = 'fulfilled';
    }

    public function status(): string
    {
        return $this->status;
    }
}
