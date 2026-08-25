<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| BASE CONTROLLER
|--------------------------------------------------------------------------
|
| All application controllers will extend this class.
|
| Example:
|
| class HomeController extends Controller
| {
|     public function index(): void
|     {
|         $this->view('home.index');
|     }
| }
|
*/

class Controller
{
    /**
     * Load a view.
     *
     * Example:
     *
     * $this->view('home.index');
     *
     * Loads:
     *
     * app/Views/home/index.php
     */
    protected function view(string $view, array $data = []): void
    {
        /*
        |--------------------------------------------------------------------------
        | CONVERT DOT NOTATION TO FILE PATH
        |--------------------------------------------------------------------------
        |
        | home.index
        |
        | becomes:
        |
        | home/index.php
        |
        */

        $viewPath = str_replace('.', '/', $view);

        $viewFile = APP_PATH . '/Views/' . $viewPath . '.php';


        /*
        |--------------------------------------------------------------------------
        | CHECK IF VIEW EXISTS
        |--------------------------------------------------------------------------
        */

        if (!file_exists($viewFile)) {
            throw new RuntimeException(
                "View not found: {$viewFile}"
            );
        }


        /*
        |--------------------------------------------------------------------------
        | MAKE DATA AVAILABLE TO THE VIEW
        |--------------------------------------------------------------------------
        |
        | Example:
        |
        | $this->view('home.index', [
        |     'title' => 'Dashboard'
        | ]);
        |
        | Then inside the view:
        |
        | <?= $title ?>
        |
        */

        extract($data, EXTR_SKIP);


        /*
        |--------------------------------------------------------------------------
        | LOAD THE VIEW
        |--------------------------------------------------------------------------
        */

        require $viewFile;
    }


    /**
     * Redirect to another application route.
     *
     * Example:
     *
     * $this->redirect('/login');
     */
    protected function redirect(string $path): never
    {
        $path = '/' . ltrim($path, '/');

        header('Location: ' . BASE_URL . $path);

        exit;
    }
}