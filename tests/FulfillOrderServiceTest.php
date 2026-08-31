<?php

declare(strict_types=1);

namespace Showcase\Fulfillment\Tests;

use PHPUnit\Framework\TestCase;
use Showcase\Fulfillment\Command\FulfillOrderCommand;
use Showcase\Fulfillment\Domain\Order;
use Showcase\Fulfillment\Exception\GatewayUnavailable;
use Showcase\Fulfillment\Exception\OrderNotFulfillable;
use Showcase\Fulfillment\Service\FulfillOrderService;
use Showcase\Fulfillment\Tests\Fakes\FakeGateway;
use Showcase\Fulfillment\Tests\Fakes\InMemoryIdempotencyStore;
use Showcase\Fulfillment\Tests\Fakes\InMemoryOrderRepository;
use Showcase\Fulfillment\Tests\Fakes\SpyTransactionManager;

final class FulfillOrderServiceTest extends TestCase
{
    public function testFulfillsPaidOrderAndCommits(): void
    {
        [$service, $orders, $gateway, $tx] = $this->build();
        $orders->seed(new Order('ORD_100', 'paid'));
        $result = $service->handle(new FulfillOrderCommand('ORD_100', 'req:ORD_100:0001'));
        self::assertSame('ful_ORD_100', $result->reference);
        self::assertSame('fulfilled', $orders->find('ORD_100')?->status());
        self::assertSame(1, $gateway->calls);
        self::assertSame(1, $tx->commits);
        self::assertSame(0, $tx->rollbacks);
    }

    public function testReplayDoesNotCallGatewayTwice(): void
    {
        [$service, $orders, $gateway] = $this->build();
        $orders->seed(new Order('ORD_101', 'paid'));
        $command = new FulfillOrderCommand('ORD_101', 'req:ORD_101:0001');
        $first = $service->handle($command);
        $second = $service->handle($command);
        self::assertFalse($first->replayed);
        self::assertTrue($second->replayed);
        self::assertSame(1, $gateway->calls);
    }

    public function testRejectsAlreadyFulfilledOrder(): void
    {
        [$service, $orders] = $this->build();
        $orders->seed(new Order('ORD_102', 'fulfilled'));
        $this->expectException(OrderNotFulfillable::class);
        $service->handle(new FulfillOrderCommand('ORD_102', 'req:ORD_102:0001'));
    }

    public function testGatewayFailureDoesNotOpenLocalTransactionAndLeavesOrderPaid(): void
    {
        $orders = new InMemoryOrderRepository();
        $orders->seed(new Order('ORD_103', 'paid'));
        $gateway = new FakeGateway(true);
        $tx = new SpyTransactionManager();
        $service = new FulfillOrderService($orders, $gateway, new InMemoryIdempotencyStore(), $tx);

        try {
            $service->handle(new FulfillOrderCommand('ORD_103', 'req:ORD_103:0001'));
            self::fail('Expected gateway failure.');
        } catch (GatewayUnavailable) {
            self::assertSame('paid', $orders->find('ORD_103')?->status());
            self::assertSame(0, $tx->begins);
            self::assertSame(0, $tx->rollbacks);
            self::assertSame(0, $tx->commits);
        }
    }

    private function build(): array
    {
        $orders = new InMemoryOrderRepository();
        $gateway = new FakeGateway();
        $tx = new SpyTransactionManager();
        $service = new FulfillOrderService($orders, $gateway, new InMemoryIdempotencyStore(), $tx);
        return [$service, $orders, $gateway, $tx];
    }
}
