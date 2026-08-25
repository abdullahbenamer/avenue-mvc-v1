<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| ROUTER
|--------------------------------------------------------------------------
|
| The Router stores application routes and matches the current request
| to the correct controller and action.
|
*/

class Router
{
    /**
     * Registered GET routes.
     */
    private array $getRoutes = [];


    /**
     * Registered POST routes.
     */
    private array $postRoutes = [];


    /**
     * Register a GET route.
     *
     * Example:
     * $router->get('/', 'HomeController@index');
     */
    public function get(string $uri, string $action): void
    {
        $this->getRoutes[$this->normalizeUri($uri)] = $action;
    }


    /**
     * Register a POST route.
     *
     * Example:
     * $router->post('/login', 'AuthController@login');
     */
    public function post(string $uri, string $action): void
    {
        $this->postRoutes[$this->normalizeUri($uri)] = $action;
    }


    /**
     * Process the current request.
     */
    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        $requestUri = $_SERVER['REQUEST_URI'] ?? '/';

        /*
        |--------------------------------------------------------------------------
        | REMOVE QUERY STRING
        |--------------------------------------------------------------------------
        |
        | Example:
        |
        | /training-courses?page=2
        |
        | becomes:
        |
        | /training-courses
        |
        */

        $path = parse_url($requestUri, PHP_URL_PATH) ?? '/';


        /*
        |--------------------------------------------------------------------------
        | REMOVE BASE URL
        |--------------------------------------------------------------------------
        |
        | Local request:
        |
        | /avenue-mvc-v1/mvc-migration/public/training-courses
        |
        | becomes:
        |
        | /training-courses
        |
        */

        $baseUrl = rtrim(BASE_URL, '/');

        if ($baseUrl !== '' && str_starts_with($path, $baseUrl)) {
            $path = substr($path, strlen($baseUrl));
        }


        $path = $this->normalizeUri($path);


        /*
        |--------------------------------------------------------------------------
        | FIND MATCHING ROUTE
        |--------------------------------------------------------------------------
        */

        $routes = match ($method) {
            'GET'   => $this->getRoutes,
            'POST'  => $this->postRoutes,
            default => [],
        };


        if (!isset($routes[$path])) {
            $this->notFound();
            return;
        }


        /*
        |--------------------------------------------------------------------------
        | GET CONTROLLER AND METHOD
        |--------------------------------------------------------------------------
        |
        | Example:
        |
        | HomeController@index
        |
        | becomes:
        |
        | Controller: HomeController
        | Method: index
        |
        */

        [$controllerName, $methodName] = explode(
            '@',
            $routes[$path],
            2
        );


        /*
        |--------------------------------------------------------------------------
        | LOAD CONTROLLER FILE
        |--------------------------------------------------------------------------
        */

        $controllerFile =
            APP_PATH . '/Controllers/' . $controllerName . '.php';


        if (!file_exists($controllerFile)) {
            throw new RuntimeException(
                "Controller file not found: {$controllerFile}"
            );
        }


        require_once $controllerFile;


        /*
        |--------------------------------------------------------------------------
        | CREATE CONTROLLER
        |--------------------------------------------------------------------------
        */

        if (!class_exists($controllerName)) {
            throw new RuntimeException(
                "Controller class not found: {$controllerName}"
            );
        }

        $controller = new $controllerName();


        /*
        |--------------------------------------------------------------------------
        | CALL CONTROLLER METHOD
        |--------------------------------------------------------------------------
        */

        if (!method_exists($controller, $methodName)) {
            throw new RuntimeException(
                "Controller method not found: {$controllerName}@{$methodName}"
            );
        }

        $controller->$methodName();
    }


    /**
     * Normalize a URI.
     *
     * Ensures:
     *
     * /training-courses/
     *
     * becomes:
     *
     * /training-courses
     */
    private function normalizeUri(string $uri): string
    {
        $uri = '/' . trim($uri, '/');

        return $uri === '/' ? '/' : rtrim($uri, '/');
    }


    /**
     * Display a simple 404 response.
     */
    private function notFound(): void
    {
        http_response_code(404);

        echo '<h1>404 - Page Not Found</h1>';
    }
}