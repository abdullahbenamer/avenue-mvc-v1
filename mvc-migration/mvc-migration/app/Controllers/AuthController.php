<?php
declare(strict_types=1);

class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            $this->redirect('/');
        }

        $this->view('auth/login', [
            'title' => 'Sign In',
            'flash' => Auth::pullFlash(),
        ]);
    }

    public function login(): void
    {
        if (!Auth::verifyCsrf($_POST['_token'] ?? null)) {
            Auth::flash('error', 'Your session expired. Please try again.');
            $this->redirect('/login');
        }

        $username = trim((string) ($_POST['user_name'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            Auth::flash('error', 'Enter your username and password.');
            $this->redirect('/login');
        }

        $user = (new UserModel())->findByUsername($username);

        if (!$user || !(int) $user['is_active'] ||
            !password_verify($password, $user['user_password'])) {
            Auth::flash('error', 'Invalid username or password.');
            $this->redirect('/login');
        }

        if (password_needs_rehash($user['user_password'], PASSWORD_DEFAULT)) {
            $db = Database::connection();
            $statement = $db->prepare(
                'UPDATE users SET user_password = :password WHERE user_id = :id'
            );
            $statement->execute([
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'id' => $user['user_id'],
            ]);
        }

        Auth::login($user);
        Auth::flash('success', 'Welcome back, ' . $user['full_name'] . '.');
        $this->redirect('/');
    }

    public function logout(): void
    {
        if (!Auth::verifyCsrf($_POST['_token'] ?? null)) {
            $this->abort(419, 'Invalid security token.');
        }

        Auth::logout();
        Auth::flash('success', 'You have signed out.');
        $this->redirect('/login');
    }
}
