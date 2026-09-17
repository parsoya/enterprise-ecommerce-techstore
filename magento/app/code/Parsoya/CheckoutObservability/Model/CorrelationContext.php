<?php
declare(strict_types=1);
namespace Parsoya\CheckoutObservability\Model;
use Parsoya\TechStoreCore\Api\CorrelationContextInterface;
final class CorrelationContext implements CorrelationContextInterface
{
    private ?string $correlationId = null;
    public function id(): string { return $this->correlationId ??= bin2hex(random_bytes(12)); }
}
