<?php
declare(strict_types=1);

/**
 * Router with GET/POST/PUT/PATCH/DELETE and named path parameters.
 * Example: $router->get('/courses/:id', 'CoursesController@show');
 */
class Router
{
    private array $routes = [];

    public function get(string $uri, string $action): void    { $this->add('GET', $uri, $action); }
    public function post(string $uri, string $action): void   { $this->add('POST', $uri, $action); }
    public function put(string $uri, string $action): void    { $this->add('PUT', $uri, $action); }
    public function patch(string $uri, string $action): void  { $this->add('PATCH', $uri, $action); }
    public function delete(string $uri, string $action): void { $this->add('DELETE', $uri, $action); }

    private function add(string $method, string $uri, string $action): void
    {
        if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*@[A-Za-z_][A-Za-z0-9_]*$/', $action)) {
            throw new InvalidArgumentException('Invalid route action.');
        }

        $this->routes[] = [
            'method' => $method,
            'uri' => $this->normalizeUri($uri),
            'action' => $action,
        ];
    }

    public function dispatch(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $path = $this->normalizeUri($this->removeBasePath($requestPath));
        $pathMatched = false;

        foreach ($this->routes as $route) {
            $parameters = $this->match($route['uri'], $path);
            if ($parameters === null) {
                continue;
            }

            $pathMatched = true;
            if ($route['method'] !== $method) {
                continue;
            }

            [$controllerName, $methodName] = explode('@', $route['action'], 2);
            $controllerFile = APP_PATH . '/Controllers/' . $controllerName . '.php';

            if (!is_file($controllerFile)) {
                throw new RuntimeException('Controller file not found: ' . $controllerFile);
            }

            require_once $controllerFile;

            if (!class_exists($controllerName) ||
                !is_subclass_of($controllerName, Controller::class)) {
                throw new RuntimeException('Invalid controller class: ' . $controllerName);
            }

            $controller = new $controllerName();

            if (!is_callable([$controller, $methodName]) || str_starts_with($methodName, '_')) {
                throw new RuntimeException('Invalid controller action.');
            }

            $controller->{$methodName}(...array_values($parameters));
            return;
        }

        if ($pathMatched) {
            http_response_code(405);
            header('Allow: ' . $this->allowedMethodsFor($path));
            echo '405 - Method Not Allowed';
            return;
        }

        http_response_code(404);
        echo '404 - Page Not Found';
    }

    private function match(string $routeUri, string $requestPath): ?array
    {
        $names = [];
        $pattern = preg_replace_callback(
            '/\/:([A-Za-z_][A-Za-z0-9_]*)/',
            static function (array $matches) use (&$names): string {
                $names[] = $matches[1];
                return '/([^/]+)';
            },
            $routeUri
        );

        if (!preg_match('#^' . $pattern . '$#D', $requestPath, $matches)) {
            return null;
        }

        array_shift($matches);
        $parameters = [];

        foreach ($names as $index => $name) {
            $parameters[$name] = rawurldecode($matches[$index]);
        }

        return $parameters;
    }

    private function allowedMethodsFor(string $path): string
    {
        $methods = [];
        foreach ($this->routes as $route) {
            if ($this->match($route['uri'], $path) !== null) {
                $methods[] = $route['method'];
            }
        }
        return implode(', ', array_unique($methods));
    }

    private function removeBasePath(string $path): string
    {
        $basePath = rtrim(parse_url(BASE_URL, PHP_URL_PATH) ?: '', '/');

        if ($basePath !== '' &&
            ($path === $basePath || str_starts_with($path, $basePath . '/'))) {
            $path = substr($path, strlen($basePath));
        }

        return $path === '' ? '/' : $path;
    }

    private function normalizeUri(string $uri): string
    {
        $uri = '/' . trim($uri, '/');
        return $uri === '/' ? '/' : rtrim($uri, '/');
    }
}
