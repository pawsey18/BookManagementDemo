<?php declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Book;
use Throwable;

class BookController extends Controller
{
    private Book $bookModel;

    public function __construct()
    {
        $this->requireAuth();
        $this->bookModel = new Book();
    }

    public function index(): void
    {
        $search = trim((string) ($_GET['q'] ?? ''));
        $books = $this->bookModel->allWithDetails($search);

        $this->render(
            'books/index',
            [
                'books' => $books,
                'search' => $search
            ],
            'Books — Book Management Demo',
            [
                ['label' => 'Dashboard', 'url' => '/'],
                ['label' => 'Books', 'url' => null],
            ]
        );
    }
}
?>