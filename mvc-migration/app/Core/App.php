<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| APPLICATION CORE
|--------------------------------------------------------------------------
|
| The App class is responsible for starting the MVC application.
|
*/

class App
{
    /**
     * Router instance.
     */
    private Router $router;


    /**
     * Create the application.
     */
    public function __construct()
    {
        $this->router = new Router();
    }


    /**
     * Start the application.
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | LOAD ROUTES
        |--------------------------------------------------------------------------
        |
        | The routes file will use the $router variable to register routes.
        |
        */

        $router = $this->router;

        require ROUTES_PATH . '/web.php';


        /*
        |--------------------------------------------------------------------------
        | DISPATCH CURRENT REQUEST
        |--------------------------------------------------------------------------
        */

        $this->router->dispatch();
    }
}