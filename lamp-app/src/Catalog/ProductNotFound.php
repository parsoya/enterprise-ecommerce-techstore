<?php
declare(strict_types=1);

namespace Parsoya\TechStore\Catalog;

use RuntimeException;

final class ProductNotFound extends RuntimeException
{
    public function __construct(string $sku) { parent::__construct("Product {$sku} was not found"); }
}
