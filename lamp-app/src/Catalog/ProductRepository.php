<?php
declare(strict_types=1);

namespace Parsoya\TechStore\Catalog;

use PDO;

final class ProductRepository
{
    public function __construct(private PDO $pdo) {}

    /** @return list<Product> */
    public function active(): array
    {
        $rows = $this->pdo->query('SELECT sku,name,price,quantity,active FROM products WHERE active=1 ORDER BY name')->fetchAll();
        return array_map([$this, 'map'], $rows);
    }

    public function bySku(string $sku): ?Product
    {
        $stmt = $this->pdo->prepare('SELECT sku,name,price,quantity,active FROM products WHERE sku=:sku LIMIT 1');
        $stmt->execute(['sku' => $sku]);
        $row = $stmt->fetch();
        return $row ? $this->map($row) : null;
    }

    private function map(array $row): Product
    {
        return new Product($row['sku'], $row['name'], (int) round(((float)$row['price']) * 100), (int)$row['quantity'], (bool)$row['active']);
    }
}
