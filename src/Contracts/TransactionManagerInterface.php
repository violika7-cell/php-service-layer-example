<?php

declare(strict_types=1);

namespace Showcase\Fulfillment\Contracts;

interface TransactionManagerInterface
{
    public function begin(): void;
    public function commit(): void;
    public function rollback(): void;
}
