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

    
    public function create(): void
    {
        $this->render(
            'books/form',
            [
                'book' => [
                    'book_id' => null,
                    'title' => '',
                    'isbn' => '',
                    'publish_year' => '',
                    'price' => number_format(mt_rand(1000, 5000) / 100, 2, '.', ''),
                    'description' => '',
                    'author_ids' => [],
                    'pub_ids' => [],
                ],
                'authors' => $this->bookModel->getAllAuthors(),
                'publishers' => $this->bookModel->getAllPublishers(),
                'isEdit' => false,
            ],
            'Add Book — Book Management Demo',
            [
                ['label' => 'Dashboard', 'url' => '/'],
                ['label' => 'Books', 'url' => '/books'],
                ['label' => 'Add Book', 'url' => null],
            ]
        );
    }

    public function store(): void
    {
        $input = $this->sanitizeInput($_POST);
        $error = $this->validateInput($input);

        if ($error !== null) {
            $this->setFlash('danger', $error);
            $this->redirect('/books/create');
        }

        try {
            $this->bookModel->create(
                $input,
                (array) ($_POST['author_ids'] ?? []),
                (array) ($_POST['pub_ids'] ?? [])
            );
            $this->setFlash('success', 'Book added successfully.');
            $this->redirect('/books');
        } catch (Throwable $e) {
            $this->setFlash('danger', 'Could not save book: ' . $e->getMessage());
            $this->redirect('/books/create');
        }
    }

    public function edit(): void
    {
        $bookId = (int) ($_GET['id'] ?? 0);
        $book = $bookId > 0 ? $this->bookModel->find($bookId) : null;

        if ($book === null) {
            $this->setFlash('warning', 'Book not found.');
            $this->redirect('/books');
        }

        $this->render(
            'books/form',
            [
                'book' => $book,
                'authors' => $this->bookModel->getAllAuthors(),
                'publishers' => $this->bookModel->getAllPublishers(),
                'isEdit' => true,
            ],
            'Edit Book — Book Management Demo',
            [
                ['label' => 'Dashboard', 'url' => '/'],
                ['label' => 'Books', 'url' => '/books'],
                ['label' => 'Edit Book', 'url' => null],
            ]
        );
    }

    public function update(): void
    {
        $bookId = (int) ($_POST['book_id'] ?? 0);
        if ($bookId <= 0) {
            $this->setFlash('danger', 'Invalid book ID.');
            $this->redirect('/books');
        }

        $input = $this->sanitizeInput($_POST);
        $error = $this->validateInput($input);

        if ($error !== null) {
            $this->setFlash('danger', $error);
            $this->redirect('/books/edit?id=' . $bookId);
        }

        try {
            $this->bookModel->update(
                $bookId,
                $input,
                (array) ($_POST['author_ids'] ?? []),
                (array) ($_POST['pub_ids'] ?? [])
            );
            $this->setFlash('success', 'Book updated successfully.');
            $this->redirect('/books');
        } catch (Throwable $e) {
            $this->setFlash('danger', 'Could not update book: ' . $e->getMessage());
            $this->redirect('/books/edit?id=' . $bookId);
        }
    }

    public function delete(): void
    {
        $bookId = (int) ($_POST['book_id'] ?? 0);
        if ($bookId > 0) {
            $this->bookModel->delete($bookId);
            $this->setFlash('info', 'Book deleted.');
        }

        $this->redirect('/books');
    }

    private function sanitizeInput(array $post): array
    {
        return [
            'title' => trim((string) ($post['title'] ?? '')),
            'isbn' => preg_replace('/[^0-9Xx]/', '', (string) ($post['isbn'] ?? '')) ?? '',
            'publish_year' => trim((string) ($post['publish_year'] ?? '')),
            'price' => trim((string) ($post['price'] ?? '25.00')),
            'description' => trim((string) ($post['description'] ?? '')),
        ];
    }

    public function quickStore(): void
    {
        $title = trim((string) ($_POST['title'] ?? ''));
        $isbn = preg_replace('/[^0-9Xx]/', '', (string) ($_POST['isbn'] ?? '')) ?? '';
        $publishYear = trim((string) ($_POST['publish_year'] ?? ''));
        $priceRaw = trim((string) ($_POST['price'] ?? ''));
        $authorsRaw = trim((string) ($_POST['authors'] ?? ''));
        $publishersRaw = trim((string) ($_POST['publishers'] ?? ''));

        if ($title === '') {
            $this->setFlash('danger', 'Book title is required to add to catalog.');
            $this->redirect('/orders/shop');
        }

        if ($publishYear !== '' && !ctype_digit($publishYear)) {
            $publishYear = '';
        }

        if ($priceRaw === '' || !is_numeric($priceRaw) || (float) $priceRaw < 0) {
            $priceRaw = number_format(mt_rand(1299, 4499) / 100, 2, '.', '');
        } else {
            $priceRaw = number_format((float) $priceRaw, 2, '.', '');
        }

        try {
            $authorIds = $this->bookModel->findOrCreateAuthors($authorsRaw);
            $pubIds = $this->bookModel->findOrCreatePublishers($publishersRaw);

            $this->bookModel->create(
                [
                    'title' => $title,
                    'isbn' => substr($isbn, 0, 13),
                    'publish_year' => $publishYear,
                    'price' => $priceRaw,
                    'description' => '',
                ],
                $authorIds,
                $pubIds
            );

            $this->setFlash(
                'success',
                'Added "' . $title . '" ($' . $priceRaw . ') with authors and publishers linked.'
            );
        } catch (Throwable $e) {
            $this->setFlash('danger', 'Could not add book: ' . $e->getMessage());
        }

        $this->redirect('/orders/shop');
    }

       private function validateInput(array $input): ?string
    {
        if ($input['title'] === '') {
            return 'Book title is required.';
        }
        if ($input['isbn'] !== '' && strlen($input['isbn']) > 13) {
            return 'ISBN must be 13 characters or fewer.';
        }
        if ($input['publish_year'] !== '' && (!ctype_digit($input['publish_year']) || (int) $input['publish_year'] > 2100)) {
            return 'Publish year must be a valid year.';
        }
        if (!is_numeric($input['price']) || (float) $input['price'] < 0) {
            return 'Price must be a valid non-negative amount.';
        }
        return null;
    }
}
?>