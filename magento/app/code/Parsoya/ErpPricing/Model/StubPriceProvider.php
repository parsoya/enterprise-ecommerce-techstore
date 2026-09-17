<?php
declare(strict_types=1);
// Book example: TS-ERP-02
namespace Parsoya\ErpPricing\Model;
use Parsoya\ErpPricing\Api\PriceProviderInterface;
use Parsoya\ErpPricing\Api\Data\PriceResultInterface;
final class StubPriceProvider implements PriceProviderInterface
{
    public function get(string $sku, int $quantity, string $customerReference): PriceResultInterface
    {
        $base = str_contains($sku, 'WARRANTY') ? 49.00 : 100.00;
        $amount = $quantity >= 10 ? $base * .95 : $base;
        return new PriceResult($amount, 'USD', 'educational_stub');
    }
}
