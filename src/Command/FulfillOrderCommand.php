<?php

declare(strict_types=1);

namespace Showcase\Fulfillment\Command;

final class FulfillOrderCommand
{
    public function __construct(
        public readonly string $orderId,
        public readonly string $idempotencyKey
    ) {
        if (!preg_match('/^[A-Za-z0-9_-]{3,80}$/', $orderId)) {
            throw new \InvalidArgumentException('Invalid order ID.');
        }
        if (!preg_match('/^[A-Za-z0-9._:-]{12,120}$/', $idempotencyKey)) {
            throw new \InvalidArgumentException('Invalid idempotency key.');
        }
    }
}
