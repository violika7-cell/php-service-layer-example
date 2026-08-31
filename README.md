# PHP Service Layer Example

[![CI](https://github.com/violika7-cell/php-service-layer-example/actions/workflows/ci.yml/badge.svg)](https://github.com/violika7-cell/php-service-layer-example/actions/workflows/ci.yml)
![PHP](https://img.shields.io/badge/PHP-8.1%2B-777bb4)

A framework-agnostic PHP 8.1+ showcase demonstrating a small service layer for reliable, idempotent order fulfillment.

> **Showcase note:** this repository is synthetic and intentionally generic. It contains no client code, credentials, production data, or proprietary implementation details.

## Problem

A backend receives requests to fulfill orders. Requests can be retried because of network failures, queue redelivery, or user repetition. The application must avoid performing the same fulfillment twice while still surfacing meaningful failures.

The implementation should also keep domain/application logic independent from a specific framework, database, or queue system.

## Architecture

```text
Controller / Queue Consumer / CLI
            |
            v
   FulfillOrderService
      /      |       \\
     v       v        v
OrderRepo  Gateway  TxManager
     |       |        |
     +-------+--------+
         infrastructure adapters
```

The service receives interfaces and contains the orchestration rules. Infrastructure details stay outside the application layer.

## What this repository demonstrates

- typed PHP 8.1+ code
- immutable value objects/DTOs
- service-layer orchestration
- dependency inversion
- explicit transaction boundary
- idempotency handling
- domain exceptions
- retry classification
- deterministic unit tests
- GitHub Actions CI

## Domain flow

`FulfillOrderCommand` contains:

- order ID;
- idempotency key.

`FulfillOrderService` then:

1. checks whether the request was already processed;
2. loads the order;
3. verifies that the order is eligible;
4. calls the fulfillment gateway with the same idempotency key;
5. opens a short local transaction;
6. marks the order fulfilled;
7. persists the idempotency result;
8. commits the transaction.

If a step fails, the transaction is rolled back and the error is classified as retryable or permanent.

## Installation

```bash
composer install
composer test
```

Requires PHP 8.1+.

## Decisions

### Framework-independent application layer

The service has no dependency on Laravel, Symfony, WordPress, PDO, or a specific queue. This makes the orchestration portable and easy to test.

### Idempotency is explicit

The caller supplies an idempotency key. Completed keys are persisted so a repeated command returns the previous result instead of triggering fulfillment twice.

### Transaction boundary is visible

The transaction manager is an explicit dependency. The remote call happens **before** the local database transaction so a slow network request does not hold database locks. The gateway receives the same idempotency key, allowing a retry to safely reuse the external result if local persistence previously failed.

### Retryable vs permanent errors

Infrastructure/network failures can be retried, while invalid business state should normally fail permanently. The example models this distinction with dedicated exception types.

## Error handling

The service distinguishes:

- `OrderNotFound` — permanent;
- `OrderNotFulfillable` — permanent;
- `GatewayUnavailable` — retryable;
- unexpected infrastructure errors — rolled back and rethrown.

A queue worker can use this classification to decide whether to retry, dead-letter, or alert.

## Security considerations

This repository has no HTTP layer, but in production I would enforce security at the application boundary:

- authenticate and authorize the caller before constructing the command;
- validate order ownership/tenant boundaries;
- never trust a client-supplied monetary total or fulfillment state;
- keep API credentials in environment/secret storage;
- redact sensitive values from logs;
- use sufficiently random idempotency keys or scope them to an authenticated actor;
- validate webhook signatures before invoking the service;
- prevent cross-tenant access in repository implementations.

## Testing

Tests cover:

- successful fulfillment;
- idempotent replay;
- already-fulfilled order;
- gateway outage and rollback;
- prevention of state mutation when fulfillment fails.

```bash
composer test
```

## How I would extend this in production

- PDO/ORM repository adapters;
- Redis or database-backed idempotency store;
- outbox pattern for reliable events;
- structured logging with correlation IDs;
- metrics and tracing;
- retry/backoff policy in the queue worker;
- optimistic locking/version columns;
- tenant-aware repositories;
- integration/contract tests for external gateways.

## Repository purpose

The goal is not to provide a complete commerce system. It is a compact example of how I isolate business workflows, model failure cases, and make backend code testable and maintainable.

## License

MIT
