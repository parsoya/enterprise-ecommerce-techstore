<?php
declare(strict_types=1);

namespace Parsoya\TechStore\MagentoTests\ErpPricing;

use Parsoya\ErpPricing\Model\PriceResult;
use PHPUnit\Framework\TestCase;

final class PriceResultTest extends TestCase
{
    public function testItPreservesAmountCurrencyAndProvenance(): void
    {
        $result = new PriceResult(95.00, 'USD', 'educational_stub');

        self::assertSame(95.00, $result->amount());
        self::assertSame('USD', $result->currency());
        self::assertSame('educational_stub', $result->source());
    }
}
