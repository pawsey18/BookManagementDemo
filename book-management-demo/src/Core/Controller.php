<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    /**
     * @param array<string, mixed> $data
     * @param array<int, array{label: string, url: ?string}> $breadcrumbs
     */
    protected function render(
        string $view,
        array $data = [],
        string $pageTitle = 'Book Management Demo',
        array $breadcrumbs = [],
        string $layout = 'main'
    ): void {
        $viewFile = dirname(__DIR__, 2) . '/views/' . ltrim($view, '/') . '.php';
        $layoutFile = dirname(__DIR__, 2) . '/views/layouts/' . $layout . '.php';

        if (!is_file($viewFile)) {
            http_response_code(500);
            exit('View not found: ' . htmlspecialchars($view, ENT_QUOTES, 'UTF-8'));
        }

        extract($data, EXTR_SKIP);

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        require $layoutFile;
    }

    protected function redirect(string $path): never
    {
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        $base = ($scriptDir === '/' || $scriptDir === '.') ? '' : rtrim($scriptDir, '/');
        $target = $base . '/' . ltrim($path, '/');

        header('Location: ' . app_url($path));
        exit;
    }

    protected function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message,
        ];
    }

    protected function isLoggedIn(): bool
    {
        return !empty($_SESSION['user_id']);
    }

    protected function requireAuth(): void
    {
        if (!$this->isLoggedIn()) {
            $this->setFlash('warning', 'Please sign in first.');
            $this->redirect('/login');
        }
    }
}