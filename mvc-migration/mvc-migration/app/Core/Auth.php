<?php
declare(strict_types=1);

/**
 * Session authentication, role checks, CSRF protection and flash messages.
 */
final class Auth
{
    private const SESSION_USER_KEY = 'auth_user';

    public static function check(): bool
    {
        return isset($_SESSION[self::SESSION_USER_KEY]['user_id']);
    }

    public static function user(): ?array
    {
        return self::check() ? $_SESSION[self::SESSION_USER_KEY] : null;
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true);

        $_SESSION[self::SESSION_USER_KEY] = [
            'user_id'   => (int) $user['user_id'],
            'user_name' => (string) $user['user_name'],
            'full_name' => (string) $user['full_name'],
            'user_role' => (string) $user['user_role'],
            'avatar'    => $user['avatar'] ?? null,
        ];
    }

    public static function logout(): void
    {
        unset($_SESSION[self::SESSION_USER_KEY]);
        session_regenerate_id(true);
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            self::flash('error', 'Please sign in to continue.');
            header('Location: ' . rtrim(BASE_URL, '/') . '/login');
            exit;
        }
    }

    public static function requireRole(string ...$roles): void
    {
        self::requireLogin();
        $user = self::user();

        if (!$user || !in_array($user['user_role'], $roles, true)) {
            http_response_code(403);
            echo '403 - You are not authorized to access this page.';
            exit;
        }
    }

    public static function csrfToken(): string
    {
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['_csrf_token'];
    }

    public static function verifyCsrf(?string $token): bool
    {
        return is_string($token)
            && isset($_SESSION['_csrf_token'])
            && hash_equals($_SESSION['_csrf_token'], $token);
    }

    public static function flash(string $type, string $message): void
    {
        $_SESSION['_flash'] = ['type' => $type, 'message' => $message];
    }

    public static function pullFlash(): ?array
    {
        $message = $_SESSION['_flash'] ?? null;
        unset($_SESSION['_flash']);
        return is_array($message) ? $message : null;
    }
}
