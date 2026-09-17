<?php
declare(strict_types=1);

namespace Parsoya\TechStore\MagentoTests\ErpPricing;

use Parsoya\ErpPricing\Model\StubPriceProvider;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class StubPriceProviderTest extends TestCase
{
    #[DataProvider('priceCases')]
    public function testItReturnsDeterministicPriceWithProvenance(string $sku, int $quantity, float $expected): void
    {
        $result = (new StubPriceProvider())->get($sku, $quantity, 'fictional-customer');

        self::assertSame($expected, $result->amount());
        self::assertSame('USD', $result->currency());
        self::assertSame('educational_stub', $result->source());
    }

    public static function priceCases(): array
    {
        return [
            'standard price' => ['TS-SERVER-01', 1, 100.00],
            'volume price' => ['TS-SERVER-01', 10, 95.00],
            'warranty price' => ['TS-WARRANTY-01', 1, 49.00],
            'warranty volume price' => ['TS-WARRANTY-01', 10, 46.55],
        ];
    }
}
