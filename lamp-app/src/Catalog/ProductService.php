<?php
declare(strict_types=1);

namespace Parsoya\TechStore\Catalog;

final class ProductService
{
    public function __construct(private ProductRepository $products) {}

    /** @return list<Product> */
    public function catalog(): array { return $this->products->active(); }

    public function visibleProduct(string $sku): Product
    {
        $product = $this->products->bySku(strtoupper(trim($sku)));
        if (!$product || !$product->active) {
            throw new ProductNotFound($sku);
        }
        return $product;
    }
}
