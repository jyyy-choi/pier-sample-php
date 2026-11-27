<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use FastRoute\RouteCollector;
use Pier\Sample\Page;

$dispatcher = FastRoute\simpleDispatcher(function (RouteCollector $r): void {
    $r->addRoute('GET', '/', 'home');
    $r->addRoute('GET', '/healthz', 'healthz');
});

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$route = $dispatcher->dispatch('GET', $path);

if ($route[0] === FastRoute\Dispatcher::FOUND && $route[1] === 'healthz') {
    header('Content-Type: application/json');
    echo json_encode(['ok' => true, 'php' => PHP_VERSION]);
    exit;
}

header('Content-Type: text/html; charset=utf-8');
echo Page::html($path);
