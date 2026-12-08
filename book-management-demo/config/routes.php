<?php declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\BookController;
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
};
