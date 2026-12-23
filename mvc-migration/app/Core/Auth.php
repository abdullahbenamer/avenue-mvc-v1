<?php
declare(strict_types=1);

/**
 * Session-based authentication and role authorization helpers.
 */
final class Auth
{
    private const SESSION_KEY = 'auth_user';

    public static function check(): bool
    {
        return isset($_SESSION[self::SESSION_KEY]['user_id']);
    }

    public static function user(): ?array
    {
        return self::check() ? $_SESSION[self::SESSION_KEY] : null;
    }

    public static function id(): ?int
    {
        return self::check() ? (int) $_SESSION[self::SESSION_KEY]['user_id'] : null;
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true);

        $_SESSION[self::SESSION_KEY] = [
            'user_id' => (int) $user['user_id'],
            'role_id' => (int) $user['role_id'],
            'role_code' => (string) $user['role_code'],
            'role_name' => (string) $user['role_name'],
            'role_name_ar' => $user['role_name_ar'] ?? '',
            'username' => (string) $user['username'],
            'email' => $user['email'] ?? null,
            'full_name' => (string) $user['full_name'],
            'full_name_ar' => $user['full_name_ar'] ?? '',
            'avatar' => $user['avatar'] ?? null,
            'preferred_language' => (string) $user['preferred_language'],
        ];
    }

    public static function logout(): void
    {
        unset($_SESSION[self::SESSION_KEY]);
        session_regenerate_id(true);
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            header('Location: ' . rtrim(BASE_URL, '/') . '/login');
            exit;
        }
    }

    /**
     * Check whether the signed-in user has one of the supplied role codes.
     * Role codes come from roles.role_code, not hard-coded role IDs.
     */
    public static function hasRole(string ...$roleCodes): bool
    {
        if (!self::check() || $roleCodes === []) {
            return false;
        }

        $currentRole = strtoupper((string) ($_SESSION[self::SESSION_KEY]['role_code'] ?? ''));

        foreach ($roleCodes as $roleCode) {
            if ($currentRole === strtoupper(trim($roleCode))) {
                return true;
            }
        }

        return false;
    }

    /**
     * Require authentication and at least one matching role code.
     * Responds with HTTP 403 when the user is signed in but unauthorized.
     */
    public static function requireRole(string ...$roleCodes): void
    {
        self::requireLogin();

        if (!self::hasRole(...$roleCodes)) {
            http_response_code(403);
            header('Content-Type: text/html; charset=utf-8');
            echo '<!doctype html><html lang="en"><head><meta charset="utf-8">';
            echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
            echo '<title>403 - Access Denied</title>';
            echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">';
            echo '</head><body class="bg-light"><main class="container py-5">';
            echo '<div class="alert alert-danger"><h1 class="h4">403 - Access Denied</h1>';
            echo '<p class="mb-0">You do not have permission to access this page.</p></div>';
            echo '<a class="btn btn-primary" href="' .
                htmlspecialchars(rtrim(BASE_URL, '/') . '/', ENT_QUOTES, 'UTF-8') .
                '">Back to dashboard</a>';
            echo '</main></body></html>';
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

    public static function avatarUrl(?string $avatar): string
    {
        $default = rtrim(BASE_URL, '/') . '/assets/images/default-avatar.svg';

        if ($avatar === null || trim($avatar) === '') {
            return $default;
        }

        $avatar = ltrim(str_replace('\\', '/', trim($avatar)), '/');

        if (str_contains($avatar, '..') ||
            preg_match('~^[a-z][a-z0-9+.-]*:~i', $avatar)) {
            return $default;
        }

        $publicFile = rtrim(PUBLIC_PATH, '/\\') . DIRECTORY_SEPARATOR
            . str_replace('/', DIRECTORY_SEPARATOR, $avatar);

        if (!is_file($publicFile)) {
            return $default;
        }

        return rtrim(BASE_URL, '/') . '/' . $avatar;
    }
}
