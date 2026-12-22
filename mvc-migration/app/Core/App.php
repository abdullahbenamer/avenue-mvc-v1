<?php
declare(strict_types=1);

/** Application bootstrap and route dispatch. */
class App
{
    private Router $router;

    public function __construct()
    {
        $this->router = new Router();
    }

    public function run(): void
    {
        $routesFile = ROUTES_PATH . '/web.php';

        if (!is_file($routesFile)) {
            throw new RuntimeException('Routes file not found: ' . $routesFile);
        }

        $router = $this->router;
        require $routesFile;

        $this->router->dispatch();
    }
}
