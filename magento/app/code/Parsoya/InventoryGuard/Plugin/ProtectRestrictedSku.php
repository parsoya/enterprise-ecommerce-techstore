<?php
declare(strict_types=1);
// Book example: TS-INV-01
namespace Parsoya\InventoryGuard\Plugin;
use Magento\InventorySalesApi\Api\IsProductSalableInterface;
final class ProtectRestrictedSku
{
    public function afterExecute(IsProductSalableInterface $subject, bool $result, string $sku, int $stockId): bool
    {
        if (!$result) { return false; }
        return !str_starts_with(strtoupper($sku), 'RESTRICTED-');
    }
}
