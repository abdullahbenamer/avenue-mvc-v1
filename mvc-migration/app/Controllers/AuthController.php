<?php
declare(strict_types=1);

final class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            $this->redirect('/');
        }

        $this->view('auth.login', [
            'title' => 'Sign In',
            'error' => $_SESSION['_flash_error'] ?? null,
        ]);

        unset($_SESSION['_flash_error']);
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->abort(405, 'Method Not Allowed');
        }

        if (!Auth::verifyCsrf($_POST['_csrf_token'] ?? null)) {
            http_response_code(419);
            $this->view('auth.login', [
                'title' => 'Sign In',
                'error' => 'Your session expired. Please try again.',
            ]);
            return;
        }

        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            http_response_code(422);
            $this->view('auth.login', [
                'title' => 'Sign In',
                'error' => 'Please enter your username and password.',
            ]);
            return;
        }

        try {
            $users = new UserModel();
            $user = $users->findActiveForLogin($username);

            if (!$user || !password_verify($password, $user['password_hash'])) {
                http_response_code(401);
                $this->view('auth.login', [
                    'title' => 'Sign In',
                    'error' => 'Invalid username or password.',
                ]);
                return;
            }

            if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
                // Rehashing is handled here without changing the user schema.
                $pdo = Database::connection();
                $statement = $pdo->prepare(
                    'UPDATE users SET password_hash = :password_hash WHERE user_id = :user_id'
                );
                $statement->execute([
                    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                    'user_id' => (int) $user['user_id'],
                ]);
            }

            $users->updateLastLogin((int) $user['user_id']);
            Auth::login($user);

            $this->redirect('/');
        } catch (Throwable $exception) {
            if (APP_DEBUG) {
                throw $exception;
            }

            error_log((string) $exception);
            http_response_code(500);
            $this->view('auth.login', [
                'title' => 'Sign In',
                'error' => 'A system error occurred. Please try again later.',
            ]);
        }
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->abort(405, 'Method Not Allowed');
        }

        if (!Auth::verifyCsrf($_POST['_csrf_token'] ?? null)) {
            $this->abort(419, 'Invalid security token.');
        }

        Auth::logout();
        $this->redirect('/login');
    }
}
