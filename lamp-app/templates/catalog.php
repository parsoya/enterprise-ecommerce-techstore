<!doctype html><html lang="en"><head><meta charset="utf-8"><title>TechStore</title></head><body>
<h1>TechStore Catalog</h1><p>A small LAMP storefront that grows with the book.</p><ul>
<?php foreach ($products as $product): ?>
<li><a href="/products/<?= rawurlencode($product->sku) ?>"><?= htmlspecialchars($product->name) ?></a>
— $<?= number_format($product->priceCents / 100, 2) ?>
<?= $product->isSalable() ? 'In stock' : 'Unavailable' ?></li>
<?php endforeach; ?>
</ul></body></html>
