<?php

declare(strict_types=1);

namespace Showcase\Fulfillment\Contracts;

use Showcase\Fulfillment\Domain\Order;

interface OrderRepositoryInterface
{
    public function find(string $orderId): ?Order;
    public function save(Order $order): void;
}
