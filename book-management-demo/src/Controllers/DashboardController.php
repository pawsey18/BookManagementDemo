<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use Config\Database;

class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();

        $db = Database::getConnection();

        $counts = [
            'books' => (int) $db->query('SELECT COUNT(*) FROM books')->fetchColumn(),
            'authors' => (int) $db->query('SELECT COUNT(*) FROM authors')->fetchColumn(),
            'publishers' => (int) $db->query('SELECT COUNT(*) FROM publishers')->fetchColumn(),
            'stock_units' => (int) $db->query('SELECT COALESCE(SUM(quantity), 0) FROM inventory')->fetchColumn(),
            'orders' => (int) $db->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
            'revenue' => (float) $db->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE status = 'paid'")->fetchColumn(),
        ];

        $this->render(
            'dashboard/index',
            [
                'userName' => $_SESSION['user_name'] ?? 'User',
                'counts' => $counts,
            ],
            'Dashboard — Book Management Demo',
            [
                ['label' => 'Dashboard', 'url' => null],
            ]
        );
    }
}