<?php

namespace core;

class Middleware
{
    public static function auth(): void
    {
        if (empty($_SESSION['user']['id'])) {
            Response::redirect(BASE_URL . '/login');
            return;
        }

        self::refreshAuthenticatedUser();
    }

    public static function syncUserStatus(): void
    {
        if (empty($_SESSION['user']['id'])) {
            return;
        }

        self::refreshAuthenticatedUser();
    }

    public static function admin(): void
    {
        self::auth();

        if (($_SESSION['user']['role'] ?? '') !== 'admin') {
            Response::redirect(BASE_URL . '/');
            return;
        }
    }

    public static function csrf(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            return;
        }

        $token = $_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        $sessionToken = $_SESSION['csrf_token'] ?? '';

        if (
            !is_string($token)
            || !is_string($sessionToken)
            || $sessionToken === ''
            || !hash_equals($sessionToken, $token)
        ) {
            $isAjax = (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
                || (isset($_SERVER['HTTP_ACCEPT']) && str_contains($_SERVER['HTTP_ACCEPT'], 'application/json'));

            if ($isAjax) {
                Response::json(['success' => false, 'message' => 'Недійсний CSRF-токен. Оновіть сторінку.'], 403);
            }

            Response::setStatus(403);
            exit('CSRF token mismatch');
        }
    }

    public static function generateCsrf(): string
    {
        if (Buffer::isActive()) {
            return '';
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function csrfField(): string
    {
        $token = htmlspecialchars(self::generateCsrf(), ENT_QUOTES, 'UTF-8');
        return '<input type="hidden" name="_csrf" value="' . $token . '">';
    }

    private static function refreshAuthenticatedUser(): void
    {
        $user = new \app\Models\User();
        $fresh = $user->find((int)$_SESSION['user']['id']);

        if (!$fresh || (int)($fresh['is_banned'] ?? 0) === 1) {
            $_SESSION = [];
            session_destroy();

            $reason = !$fresh ? 'deleted' : 'banned';
            Response::redirect(BASE_URL . '/login?reason=' . $reason);
            return;
        }

        $_SESSION['user'] = [
            'id' => $fresh['id'],
            'name' => $fresh['name'],
            'email' => $fresh['email'],
            'role' => $fresh['role'],
        ];
    }
}