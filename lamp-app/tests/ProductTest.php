<?php
declare(strict_types=1);

namespace Parsoya\TechStore\Tests;

use InvalidArgumentException;
use Parsoya\TechStore\Catalog\Product;
use PHPUnit\Framework\TestCase;

final class ProductTest extends TestCase
{
    public function testActiveProductWithQuantityIsSalable(): void
    {
        self::assertTrue((new Product('TS-1', 'Test', 1000, 1, true))->isSalable());
    }

    public function testInactiveOrEmptyProductIsNotSalable(): void
    {
        self::assertFalse((new Product('TS-1', 'Test', 1000, 0, true))->isSalable());
        self::assertFalse((new Product('TS-1', 'Test', 1000, 5, false))->isSalable());
    }

    public function testZeroPriceCanStillBeAValidProduct(): void
    {
        self::assertTrue((new Product('TS-FREE', 'Included Service', 0, 1, true))->isSalable());
    }

    /** @dataProvider invalidProductData */
    public function testInvalidValuesAreRejected(string $sku, int $priceCents, int $quantity): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Product($sku, 'Invalid product', $priceCents, $quantity, true);
    }

    /** @return iterable<string, array{string, int, int}> */
    public static function invalidProductData(): iterable
    {
        yield 'empty SKU' => ['', 1000, 1];
        yield 'blank SKU' => ['   ', 1000, 1];
        yield 'negative price' => ['TS-1', -1, 1];
        yield 'negative quantity' => ['TS-1', 1000, -1];
    }
}
