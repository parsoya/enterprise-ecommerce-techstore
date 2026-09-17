<?php
declare(strict_types=1);
// Book example: TS-PHP-01

namespace Parsoya\TechStore\Catalog;

use InvalidArgumentException;

final readonly class Product
{
    public function __construct(
        public string $sku,
        public string $name,
        public int $priceCents,
        public int $quantity,
        public bool $active,
    ) {
        if (trim($this->sku) === '') {
            throw new InvalidArgumentException('SKU must not be empty.');
        }
        if ($this->priceCents < 0) {
            throw new InvalidArgumentException('Price must not be negative.');
        }
        if ($this->quantity < 0) {
            throw new InvalidArgumentException('Quantity must not be negative.');
        }
    }

    public function isSalable(): bool
    {
        return $this->active && $this->quantity > 0;
    }
}
