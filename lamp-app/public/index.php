<?php
declare(strict_types=1);

use Parsoya\TechStore\Application;

require dirname(__DIR__) . '/vendor/autoload.php';

$app = Application::fromEnvironment($_ENV + $_SERVER);
$app->run($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
