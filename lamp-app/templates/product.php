<!doctype html><html lang="en"><head><meta charset="utf-8"><title><?= htmlspecialchars($product->name) ?></title></head><body>
<p><a href="/">Catalog</a></p><h1><?= htmlspecialchars($product->name) ?></h1>
<dl><dt>SKU</dt><dd><?= htmlspecialchars($product->sku) ?></dd><dt>Price</dt><dd>$<?= number_format($product->priceCents / 100, 2) ?></dd></dl>
<button <?= $product->isSalable() ? '' : 'disabled' ?>>Add to cart</button></body></html>
