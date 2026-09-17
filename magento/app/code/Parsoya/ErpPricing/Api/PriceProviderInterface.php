<?php
declare(strict_types=1);
namespace Parsoya\ErpPricing\Api;
use Parsoya\ErpPricing\Api\Data\PriceResultInterface;
interface PriceProviderInterface { public function get(string $sku, int $quantity, string $customerReference): PriceResultInterface; }
