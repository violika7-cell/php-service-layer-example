<?php

declare(strict_types=1);

namespace Showcase\Fulfillment\Tests\Fakes;

use Showcase\Fulfillment\Contracts\OrderRepositoryInterface;
use Showcase\Fulfillment\Domain\Order;

final class InMemoryOrderRepository implements OrderRepositoryInterface
{
    /** @var array<string,Order> */
    private array $orders = [];

    public function seed(Order $order): void { $this->orders[$order->id] = $order; }
    public function find(string $orderId): ?Order { return $this->orders[$orderId] ?? null; }
    public function save(Order $order): void { $this->orders[$order->id] = $order; }
}
