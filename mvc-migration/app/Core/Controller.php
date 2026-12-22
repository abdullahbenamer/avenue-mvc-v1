<?php
declare(strict_types=1);

/** Base controller for rendering views and returning HTTP responses. */
class Controller
{
    protected function view(string $view, array $data = []): void
    {
        $view = trim($view, '/');

        if ($view === '' || str_contains($view, '..') || str_contains($view, '\\')) {
            throw new InvalidArgumentException('Invalid view name.');
        }

        $viewFile = APP_PATH . '/Views/' . str_replace('.', '/', $view) . '.php';

        if (!is_file($viewFile)) {
            throw new RuntimeException('View not found: ' . $viewFile);
        }

        extract($data, EXTR_SKIP);
        require $viewFile;
    }

    protected function redirect(string $path, int $statusCode = 302): never
    {
        if (!in_array($statusCode, [301, 302, 303, 307, 308], true)) {
            $statusCode = 302;
        }

        if (preg_match('/^[a-z][a-z0-9+.-]*:\/\//i', $path)) {
            throw new InvalidArgumentException('External redirects are not allowed.');
        }

        $location = rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
        header('Location: ' . $location, true, $statusCode);
        exit;
    }

    protected function json(array $payload, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(
            $payload,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );
    }

    protected function abort(int $statusCode, string $message = ''): never
    {
        http_response_code($statusCode);
        echo htmlspecialchars(
            $message !== '' ? $message : (string) $statusCode,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );
        exit;
    }

    protected function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
