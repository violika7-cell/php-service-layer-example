<?php

declare(strict_types=1);
namespace Showcase\Fulfillment\Exception;
final class GatewayUnavailable extends \RuntimeException
{
    public function isRetryable(): bool { return true; }
}
