<?php

declare(strict_types=1);

namespace Showcase\Fulfillment\Contracts;

use Showcase\Fulfillment\DTO\FulfillmentResult;

interface IdempotencyStoreInterface
{
    public function find(string $key): ?FulfillmentResult;
    public function save(string $key, FulfillmentResult $result): void;
}
