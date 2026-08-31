<?php

declare(strict_types=1);

namespace Showcase\Fulfillment\Contracts;

use Showcase\Fulfillment\Domain\Order;

interface FulfillmentGatewayInterface
{
    /**
     * The gateway is expected to honor the idempotency key so retries cannot
     * create duplicate external fulfillment operations.
     */
    public function fulfill(Order $order, string $idempotencyKey): string;
}
