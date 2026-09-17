<?php
declare(strict_types=1);
// Book example: TS-MVC-01

namespace Parsoya\TechStore;

use PDO;
use Parsoya\TechStore\Catalog\ProductRepository;
use Parsoya\TechStore\Catalog\ProductService;
use Parsoya\TechStore\Http\CatalogController;

final class Application
{
    public function __construct(private CatalogController $catalog) {}

    public static function fromEnvironment(array $env): self
    {
        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            $env['DB_HOST'] ?? 'db', $env['DB_PORT'] ?? '3306', $env['DB_NAME'] ?? 'techstore');
        $pdo = new PDO($dsn, $env['DB_USER'] ?? 'techstore', $env['DB_PASSWORD'] ?? 'techstore', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        return new self(new CatalogController(new ProductService(new ProductRepository($pdo))));
    }

    public function run(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        if ($method === 'GET' && $path === '/') {
            $this->catalog->index();
            return;
        }
        if ($method === 'GET' && preg_match('#^/products/([A-Za-z0-9_-]+)$#', $path, $m)) {
            $this->catalog->show($m[1]);
            return;
        }
        http_response_code(404);
        echo 'Not Found';
    }
}
