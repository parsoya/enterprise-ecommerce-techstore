<?php
declare(strict_types=1);

namespace Parsoya\TechStore\MagentoTests\InventoryGuard;

use Magento\InventorySalesApi\Api\IsProductSalableInterface;
use Parsoya\InventoryGuard\Plugin\ProtectRestrictedSku;
use PHPUnit\Framework\TestCase;

final class ProtectRestrictedSkuTest extends TestCase
{
    public function testItNeverOverridesAnUpstreamNotSalableDecision(): void
    {
        $subject = $this->createStub(IsProductSalableInterface::class);
        $result = (new ProtectRestrictedSku())->afterExecute($subject, false, 'TS-ALLOWED-01', 1);
        self::assertFalse($result);
    }

    public function testItAllowsAnOrdinarySkuWhenMagentoAllowsIt(): void
    {
        $subject = $this->createStub(IsProductSalableInterface::class);
        $result = (new ProtectRestrictedSku())->afterExecute($subject, true, 'TS-ALLOWED-01', 1);
        self::assertTrue($result);
    }

    public function testItRejectsARestrictedSkuCaseInsensitively(): void
    {
        $subject = $this->createStub(IsProductSalableInterface::class);
        $plugin = new ProtectRestrictedSku();
        self::assertFalse($plugin->afterExecute($subject, true, 'RESTRICTED-01', 1));
        self::assertFalse($plugin->afterExecute($subject, true, 'restricted-02', 1));
    }
}
