<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| HOME CONTROLLER
|--------------------------------------------------------------------------
*/

class HomeController extends Controller
{
    /**
     * Display the application home page.
     */
    public function index(): void
    {
        $this->view('home.index', [
            'title' => APP_NAME
        ]);
    }
}