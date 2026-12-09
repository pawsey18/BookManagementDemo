<?php declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Author;
use Throwable;

class AuthorController extends Controller
{
    private Author $authorModel;

    public function __construct()
    {
        $this->requireAuth();
        $this->authorModel = new Author();
    }

    public function index(): void
    {
        $this->render(
            'authors/index',
            [
                'authors' => $this->authorModel->allWithBookCounts(),
            ],
            'Authors — Book Management Demo',
            [
                ['label' => 'Dashboard', 'url' => '/'],
                ['label' => 'Authors', 'url' => null],
            ]
        );
    }

    public function create(): void
    {
        $this->render(
            'authors/form',
            [
                'author' => [
                    'author_id' => null,
                    'first_name' => '',
                    'last_name' => '',
                ],
                'isEdit' => false,
            ],
            'Add Author — Book Management Demo',
            [
                ['label' => 'Dashboard', 'url' => '/'],
                ['label' => 'Authors', 'url' => '/authors'],
                ['label' => 'Add Author', 'url' => null],
            ]
        );
    }

    public function store(): void
    {
        $input = [
            'first_name' => trim((string) ($_POST['first_name'] ?? '')),
            'last_name' => trim((string) ($_POST['last_name'] ?? '')),
        ];

        if ($input['first_name'] === '') {
            $this->setFlash('danger', 'First name is required.');
            $this->redirect('/authors/create');
        }

        try {
            $this->authorModel->create($input);
            $this->setFlash('success', 'Author created.');
            $this->redirect('/authors');
        } catch (Throwable $e) {
            $this->setFlash('danger', 'Could not create author: ' . $e->getMessage());
            $this->redirect('/authors/create');
        }
    }

    public function edit(): void
    {
        $authorId = (int) ($_GET['id'] ?? 0);
        $author = $authorId > 0 ? $this->authorModel->find($authorId) : null;

        if ($author === null) {
            $this->setFlash('warning', 'Author not found.');
            $this->redirect('/authors');
        }

        $this->render(
            'authors/form',
            [
                'author' => $author,
                'isEdit' => true,
            ],
            'Edit Author — Book Management Demo',
            [
                ['label' => 'Dashboard', 'url' => '/'],
                ['label' => 'Authors', 'url' => '/authors'],
                ['label' => 'Edit Author', 'url' => null],
            ]
        );
    }

    public function update(): void
    {
        $authorId = (int) ($_POST['author_id'] ?? 0);
        if ($authorId <= 0) {
            $this->setFlash('danger', 'Invalid author ID.');
            $this->redirect('/authors');
        }

        $input = [
            'first_name' => trim((string) ($_POST['first_name'] ?? '')),
            'last_name' => trim((string) ($_POST['last_name'] ?? '')),
        ];

        if ($input['first_name'] === '') {
            $this->setFlash('danger', 'First name is required.');
            $this->redirect('/authors/edit?id=' . $authorId);
        }

        try {
            $this->authorModel->update($authorId, $input);
            $this->setFlash('success', 'Author updated.');
            $this->redirect('/authors');
        } catch (Throwable $e) {
            $this->setFlash('danger', 'Could not update author: ' . $e->getMessage());
            $this->redirect('/authors/edit?id=' . $authorId);
        }
    }

    public function delete(): void
    {
        $authorId = (int) ($_POST['author_id'] ?? 0);
        if ($authorId > 0) {
            $this->authorModel->delete($authorId);
            $this->setFlash('info', 'Author deleted.');
        }

        $this->redirect('/authors');
    }
}
