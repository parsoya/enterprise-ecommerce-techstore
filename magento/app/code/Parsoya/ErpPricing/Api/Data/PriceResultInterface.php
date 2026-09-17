<?php
declare(strict_types=1);
namespace Parsoya\ErpPricing\Api\Data;
interface PriceResultInterface { public function amount(): float; public function currency(): string; public function source(): string; }
