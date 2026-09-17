<?php
declare(strict_types=1);
// Book example: TS-ERP-01
namespace Parsoya\ErpPricing\Model;
use Parsoya\ErpPricing\Api\Data\PriceResultInterface;
final readonly class PriceResult implements PriceResultInterface
{
    public function __construct(private float $value, private string $currencyCode, private string $sourceName) {}
    public function amount(): float { return $this->value; }
    public function currency(): string { return $this->currencyCode; }
    public function source(): string { return $this->sourceName; }
}
