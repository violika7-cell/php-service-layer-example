<?php

declare(strict_types=1);
namespace Showcase\Fulfillment\Tests\Fakes;
use Showcase\Fulfillment\Contracts\TransactionManagerInterface;
final class SpyTransactionManager implements TransactionManagerInterface
{
    public int $begins = 0;
    public int $commits = 0;
    public int $rollbacks = 0;
    public function begin(): void { $this->begins++; }
    public function commit(): void { $this->commits++; }
    public function rollback(): void { $this->rollbacks++; }
}
