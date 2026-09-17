<?php
declare(strict_types=1);

namespace Magento\InventorySalesApi\Api;

interface IsProductSalableInterface
{
    public function execute(string $sku, int $stockId): bool;
}
