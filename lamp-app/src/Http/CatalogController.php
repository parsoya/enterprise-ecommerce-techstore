<?php
declare(strict_types=1);

namespace Parsoya\TechStore\Http;

use Parsoya\TechStore\Catalog\ProductNotFound;
use Parsoya\TechStore\Catalog\ProductService;

final class CatalogController
{
    public function __construct(private ProductService $products) {}

    public function index(): void { $this->render('catalog', ['products' => $this->products->catalog()]); }

    public function show(string $sku): void
    {
        try { $this->render('product', ['product' => $this->products->visibleProduct($sku)]); }
        catch (ProductNotFound) { http_response_code(404); echo 'Product not found'; }
    }

    private function render(string $template, array $data): void
    {
        extract($data, EXTR_SKIP);
        require dirname(__DIR__, 2) . '/templates/' . $template . '.php';
    }
}
