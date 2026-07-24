<?php

require_once __DIR__ . '/app/core/Database.php';
require_once __DIR__ . '/app/core/Router.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Autoload controllers
spl_autoload_register(function ($class) {
    if (file_exists(__DIR__ . '/app/controllers/' . $class . '.php')) {
        require_once __DIR__ . '/app/controllers/' . $class . '.php';
    } elseif (file_exists(__DIR__ . '/app/models/' . $class . '.php')) {
        require_once __DIR__ . '/app/models/' . $class . '.php';
    }
});

$router = new Router();
$config = require __DIR__ . '/app/config/config.php';
if (!defined('BASE_URL')) {
    define('BASE_URL', rtrim($config['base_url'] ?? '/victus', '/'));
}

// Define Routes
$router->get('/', [HomeController::class, 'index']);
$router->get('/admin', [AdminController::class, 'index']);
$router->get('/admin/login', [AdminController::class, 'login']);
$router->post('/admin/login', [AdminController::class, 'authenticate']);
$router->get('/admin/logout', [AdminController::class, 'logout']);
$router->get('/admin/cases/create', [AdminController::class, 'createCase']);
$router->post('/admin/cases/store', [AdminController::class, 'storeCase']);
$router->get('/admin/cases/edit', [AdminController::class, 'editCase']); // ?id=1
$router->post('/admin/cases/update', [AdminController::class, 'updateCase']);
$router->get('/admin/cases/delete', [AdminController::class, 'deleteCase']); // ?id=1

$router->get('/cctv-analytics', [ProductController::class, 'cctv']);
$router->get('/engineering-solutions', [ProductController::class, 'engineering']);
$router->get('/products/{slug}', [ProductController::class, 'show']);
$router->post('/contact/submit', [ContactController::class, 'submit']);

$router->resolve();
