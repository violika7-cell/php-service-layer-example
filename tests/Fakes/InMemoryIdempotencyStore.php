<?php

declare(strict_types=1);
namespace Showcase\Fulfillment\Tests\Fakes;
use Showcase\Fulfillment\Contracts\IdempotencyStoreInterface;
use Showcase\Fulfillment\DTO\FulfillmentResult;
final class InMemoryIdempotencyStore implements IdempotencyStoreInterface
{
    /** @var array<string,FulfillmentResult> */
    private array $items = [];
    public function find(string $key): ?FulfillmentResult { return $this->items[$key] ?? null; }
    public function save(string $key, FulfillmentResult $result): void { $this->items[$key] = $result; }
}
