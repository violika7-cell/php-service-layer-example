<?php

declare(strict_types=1);
namespace Showcase\Fulfillment\Tests\Fakes;
use Showcase\Fulfillment\Contracts\FulfillmentGatewayInterface;
use Showcase\Fulfillment\Domain\Order;
use Showcase\Fulfillment\Exception\GatewayUnavailable;
final class FakeGateway implements FulfillmentGatewayInterface
{
    public int $calls = 0;
    /** @var array<string,string> */
    private array $results = [];

    public function __construct(private readonly bool $fail = false) {}

    public function fulfill(Order $order, string $idempotencyKey): string
    {
        $this->calls++;
        if ($this->fail) { throw new GatewayUnavailable('Fulfillment provider unavailable.'); }
        return $this->results[$idempotencyKey] ??= 'ful_' . $order->id;
    }
}
