<?php
declare(strict_types=1);

namespace Parsoya\TechStore\MagentoTests\CheckoutObservability;

use Parsoya\CheckoutObservability\Model\CorrelationContext;
use PHPUnit\Framework\TestCase;

final class CorrelationContextTest extends TestCase
{
    public function testOneContextReturnsOneStableOpaqueIdentifier(): void
    {
        $context = new CorrelationContext();
        self::assertMatchesRegularExpression('/^[a-f0-9]{24}$/', $context->id());
        self::assertSame($context->id(), $context->id());
    }

    public function testSeparateContextsReceiveDifferentIdentifiers(): void
    {
        self::assertNotSame((new CorrelationContext())->id(), (new CorrelationContext())->id());
    }
}
