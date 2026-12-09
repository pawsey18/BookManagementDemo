<?php declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\AuthorController;
use App\Controllers\BookController;
use App\Controllers\DashboardController;
use App\Controllers\PublisherController;
use App\Core\Router;

return static function (Router $router): void {
    // Auth
    $router->get('/login', [AuthController::class, 'loginForm']);
    $router->post('/login', [AuthController::class, 'login']);
    $router->post('/logout', [AuthController::class, 'logout']);

    // Dashboard
    $router->get('/', [DashboardController::class, 'index']);

    // Books
    $router->get('/books', [BookController::class, 'index']);
    $router->get('/books/create', [BookController::class, 'create']);
    $router->post('/books/store', [BookController::class, 'store']);
    $router->get('/books/edit', [BookController::class, 'edit']);
    $router->post('/books/update', [BookController::class, 'update']);
    $router->post('/books/delete', [BookController::class, 'delete']);

    // Authors
    $router->get('/authors', [AuthorController::class, 'index']);
    $router->get('/authors/create', [AuthorController::class, 'create']);
    $router->post('/authors/store', [AuthorController::class, 'store']);
    $router->get('/authors/edit', [AuthorController::class, 'edit']);
    $router->post('/authors/update', [AuthorController::class, 'update']);
    $router->post('/authors/delete', [AuthorController::class, 'delete']);

    // Publishers
    $router->get('/publishers', [PublisherController::class, 'index']);
    $router->get('/publishers/create', [PublisherController::class, 'create']);
    $router->post('/publishers/store', [PublisherController::class, 'store']);
    $router->get('/publishers/edit', [PublisherController::class, 'edit']);
    $router->post('/publishers/update', [PublisherController::class, 'update']);
    $router->post('/publishers/delete', [PublisherController::class, 'delete']);
};
