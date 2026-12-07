<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    public function loginForm(): void
    {
        if ($this->isLoggedIn()) {
            $this->redirect('/');
        }

        $this->render(
            'auth/login',
            [],
            'Sign In — Book Management Demo',
            [],
            'auth'
        );
    }

    public function login(): void
    {
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            $this->setFlash('danger', 'Email and password are required.');
            $this->redirect('/login');
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if ($user === null || !password_verify($password, (string) ($user['password_hash'] ?? ''))) {
            $this->setFlash('danger', 'Invalid email or password.');
            $this->redirect('/login');
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) ($user['user_id'] ?? $user['id'] ?? 0);
        $_SESSION['user_email'] = (string) $user['email'];
        $_SESSION['user_name'] = (string) ($user['username'] ?? $user['name'] ?? $user['email']);

        $this->setFlash('success', 'Welcome back!');
        $this->redirect('/');
    }

    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                (bool) $params['secure'],
                (bool) $params['httponly']
            );
        }

        session_destroy();
        session_start();
        $this->setFlash('info', 'You have been logged out.');
        $this->redirect('/login');
    }
}