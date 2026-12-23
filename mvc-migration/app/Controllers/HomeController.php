<?php
declare(strict_types=1);

class HomeController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();

        $user = Auth::user();

        $this->view('home.index', [
            'title' => APP_NAME,
            'user' => $user,
            'avatarUrl' => Auth::avatarUrl($user['avatar'] ?? null),
            'csrfToken' => Auth::csrfToken(),
        ]);
    }

    /**
     * Temporary protected endpoint used to verify role authorization.
     * This endpoint is intentionally restricted to the ADMIN role.
     */
    public function adminAccessTest(): void
    {
        Auth::requireRole('ADMIN');

        $this->view('home.admin-access-test', [
            'title' => 'Administrator Access Test',
            'user' => Auth::user(),
        ]);
    }
}
