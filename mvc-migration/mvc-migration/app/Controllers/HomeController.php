<?php
declare(strict_types=1);

class HomeController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();

        $this->view('home/index', [
            'title' => APP_NAME,
            'currentUser' => Auth::user(),
            'flash' => Auth::pullFlash(),
        ]);
    }
}
