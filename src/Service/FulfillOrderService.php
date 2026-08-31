<?php

declare(strict_types=1);

namespace Showcase\Fulfillment\Service;

use Showcase\Fulfillment\Command\FulfillOrderCommand;
use Showcase\Fulfillment\Contracts\FulfillmentGatewayInterface;
use Showcase\Fulfillment\Contracts\IdempotencyStoreInterface;
use Showcase\Fulfillment\Contracts\OrderRepositoryInterface;
use Showcase\Fulfillment\Contracts\TransactionManagerInterface;
use Showcase\Fulfillment\DTO\FulfillmentResult;
use Showcase\Fulfillment\Exception\OrderNotFound;
use Showcase\Fulfillment\Exception\OrderNotFulfillable;

final class FulfillOrderService
{
    public function __construct(
        private readonly OrderRepositoryInterface $orders,
        private readonly FulfillmentGatewayInterface $gateway,
        private readonly IdempotencyStoreInterface $idempotency,
        private readonly TransactionManagerInterface $transactions
    ) {
    }

    public function handle(FulfillOrderCommand $command): FulfillmentResult
    {
        $existing = $this->idempotency->find($command->idempotencyKey);
        if ($existing !== null) {
            return $existing->asReplay();
        }

        $order = $this->orders->find($command->orderId);
        if ($order === null) {
            throw new OrderNotFound('Order not found.');
        }
        if (!$order->isFulfillable()) {
            throw new OrderNotFulfillable('Order is not in a fulfillable state.');
        }

        // Do not hold a database transaction open across a remote network call.
        // The external gateway must honor the same idempotency key on retries.
        $reference = $this->gateway->fulfill($order, $command->idempotencyKey);

        $this->transactions->begin();
        try {
            $order->markFulfilled();
            $this->orders->save($order);

            $result = new FulfillmentResult($order->id, $reference);
            $this->idempotency->save($command->idempotencyKey, $result);
            $this->transactions->commit();
            return $result;
        } catch (\Throwable $e) {
            $this->transactions->rollback();
            throw $e;
        }
    }
}
