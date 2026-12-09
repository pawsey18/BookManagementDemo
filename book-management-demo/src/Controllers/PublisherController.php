<?php declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Publisher;
use Throwable;

class PublisherController extends Controller
{
    private Publisher $publisherModel;

    public function __construct()
    {
        $this->requireAuth();
        $this->publisherModel = new Publisher();
    }

    public function index(): void
    {
        $this->render(
            'publishers/index',
            [
                'publishers' => $this->publisherModel->allWithBookCounts(),
            ],
            'Publishers — Book Management Demo',
            [
                ['label' => 'Dashboard', 'url' => '/'],
                ['label' => 'Publishers', 'url' => null],
            ]
        );
    }

    public function create(): void
    {
        $this->render(
            'publishers/form',
            [
                'publisher' => [
                    'pub_id' => null,
                    'pub_name' => '',
                ],
                'isEdit' => false,
            ],
            'Add Publisher — Book Management Demo',
            [
                ['label' => 'Dashboard', 'url' => '/'],
                ['label' => 'Publishers', 'url' => '/publishers'],
                ['label' => 'Add Publisher', 'url' => null],
            ]
        );
    }

    public function store(): void
    {
        $pubName = trim((string) ($_POST['pub_name'] ?? ''));

        if ($pubName === '') {
            $this->setFlash('danger', 'Publisher name is required.');
            $this->redirect('/publishers/create');
        }

        try {
            $this->publisherModel->create(['pub_name' => $pubName]);
            $this->setFlash('success', 'Publisher created.');
            $this->redirect('/publishers');
        } catch (Throwable $e) {
            $this->setFlash('danger', 'Could not create publisher: ' . $e->getMessage());
            $this->redirect('/publishers/create');
        }
    }

    public function edit(): void
    {
        $pubId = (int) ($_GET['id'] ?? 0);
        $publisher = $pubId > 0 ? $this->publisherModel->find($pubId) : null;

        if ($publisher === null) {
            $this->setFlash('warning', 'Publisher not found.');
            $this->redirect('/publishers');
        }

        $this->render(
            'publishers/form',
            [
                'publisher' => $publisher,
                'isEdit' => true,
            ],
            'Edit Publisher — Book Management Demo',
            [
                ['label' => 'Dashboard', 'url' => '/'],
                ['label' => 'Publishers', 'url' => '/publishers'],
                ['label' => 'Edit Publisher', 'url' => null],
            ]
        );
    }

    public function update(): void
    {
        $pubId = (int) ($_POST['pub_id'] ?? 0);
        if ($pubId <= 0) {
            $this->setFlash('danger', 'Invalid publisher ID.');
            $this->redirect('/publishers');
        }

        $pubName = trim((string) ($_POST['pub_name'] ?? ''));
        if ($pubName === '') {
            $this->setFlash('danger', 'Publisher name is required.');
            $this->redirect('/publishers/edit?id=' . $pubId);
        }

        try {
            $this->publisherModel->update($pubId, ['pub_name' => $pubName]);
            $this->setFlash('success', 'Publisher updated.');
            $this->redirect('/publishers');
        } catch (Throwable $e) {
            $this->setFlash('danger', 'Could not update publisher: ' . $e->getMessage());
            $this->redirect('/publishers/edit?id=' . $pubId);
        }
    }

    public function delete(): void
    {
        $pubId = (int) ($_POST['pub_id'] ?? 0);
        if ($pubId > 0) {
            $this->publisherModel->delete($pubId);
            $this->setFlash('info', 'Publisher deleted.');
        }

        $this->redirect('/publishers');
    }
}
