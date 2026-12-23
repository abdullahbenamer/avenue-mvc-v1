<?php
declare(strict_types=1);

class UserController extends Controller
{
    private const ROLES = ['ADMIN', 'ACCOUNTANT', 'USER', 'MANAGER', 'INSTRUCTOR'];

    private function adminOnly(): void
    {
        Auth::requireRole('ADMIN');
    }

    public function index(): void
    {
        $this->adminOnly();

        $this->view('users/index', [
            'title' => 'User Management',
            'users' => (new UserModel())->all(),
            'flash' => Auth::pullFlash(),
            'currentUser' => Auth::user(),
            'csrfToken' => Auth::csrfToken(),
        ]);
    }

    public function create(): void
    {
        $this->adminOnly();

        $this->view('users/form', [
            'title' => 'Create User',
            'user' => null,
            'roles' => self::ROLES,
            'errors' => [],
            'csrfToken' => Auth::csrfToken(),
        ]);
    }

    public function store(): void
    {
        $this->adminOnly();
        $this->checkCsrf();

        $data = $this->validatedInput(true);
        $this->processAvatarUpload($data['values'], $data['errors']);
        if ($data['errors']) {
            $this->view('users/form', [
                'title' => 'Create User',
                'user' => $data['values'],
                'roles' => self::ROLES,
                'errors' => $data['errors'],
                'csrfToken' => Auth::csrfToken(),
            ]);
            return;
        }

        try {
            (new UserModel())->create($data['values']);
            Auth::flash('success', 'User account created successfully.');
            $this->redirect('/users');
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $data['errors'][] = 'This username is already in use.';
                $this->view('users/form', [
                    'title' => 'Create User',
                    'user' => $data['values'],
                    'roles' => self::ROLES,
                    'errors' => $data['errors'],
                    'csrfToken' => Auth::csrfToken(),
                ]);
                return;
            }
            throw $e;
        }
    }

    public function edit(string $id): void
    {
        $this->adminOnly();
        $user = (new UserModel())->find((int) $id);

        if (!$user) {
            $this->abort(404, 'User not found.');
        }

        $this->view('users/form', [
            'title' => 'Edit User',
            'user' => $user,
            'roles' => self::ROLES,
            'errors' => [],
            'csrfToken' => Auth::csrfToken(),
        ]);
    }

    public function update(string $id): void
    {
        $this->adminOnly();
        $this->checkCsrf();

        $model = new UserModel();
        $existing = $model->find((int) $id);
        if (!$existing) {
            $this->abort(404, 'User not found.');
        }

        $data = $this->validatedInput(false);
        $this->processAvatarUpload($data['values'], $data['errors']);
        if ($data['errors']) {
            $this->view('users/form', [
                'title' => 'Edit User',
                'user' => array_merge($existing, $data['values']),
                'roles' => self::ROLES,
                'errors' => $data['errors'],
                'csrfToken' => Auth::csrfToken(),
            ]);
            return;
        }

        $current = Auth::user();
        if ((int) $current['user_id'] === (int) $id &&
            (!$data['values']['is_active'] || $data['values']['user_role'] !== 'ADMIN')) {
            $data['errors'][] = 'You cannot deactivate yourself or remove your own ADMIN role.';
            $this->view('users/form', [
                'title' => 'Edit User',
                'user' => array_merge($existing, $data['values']),
                'roles' => self::ROLES,
                'errors' => $data['errors'],
                'csrfToken' => Auth::csrfToken(),
            ]);
            return;
        }

        if ($existing['user_role'] === 'ADMIN' && (int) $existing['is_active'] === 1 &&
            (!$data['values']['is_active'] || $data['values']['user_role'] !== 'ADMIN') &&
            $model->countAdministrators() <= 1) {
            $data['errors'][] = 'At least one active administrator must remain.';
            $this->view('users/form', [
                'title' => 'Edit User',
                'user' => array_merge($existing, $data['values']),
                'roles' => self::ROLES,
                'errors' => $data['errors'],
                'csrfToken' => Auth::csrfToken(),
            ]);
            return;
        }

        try {
            $model->update((int) $id, $data['values']);
            Auth::flash('success', 'User account updated successfully.');
            $this->redirect('/users');
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $data['errors'][] = 'This username is already in use.';
                $this->view('users/form', [
                    'title' => 'Edit User',
                    'user' => array_merge($existing, $data['values']),
                    'roles' => self::ROLES,
                    'errors' => $data['errors'],
                    'csrfToken' => Auth::csrfToken(),
                ]);
                return;
            }
            throw $e;
        }
    }

    public function deactivate(string $id): void
    {
        $this->adminOnly();
        $this->checkCsrf();

        $id = (int) $id;
        $current = Auth::user();
        if ((int) $current['user_id'] === $id) {
            Auth::flash('error', 'You cannot deactivate your own account.');
            $this->redirect('/users');
        }

        $model = new UserModel();
        $target = $model->find($id);
        if (!$target) {
            $this->abort(404, 'User not found.');
        }

        if ($target['user_role'] === 'ADMIN' && (int) $target['is_active'] === 1 &&
            $model->countAdministrators() <= 1) {
            Auth::flash('error', 'At least one active administrator must remain.');
            $this->redirect('/users');
        }

        $model->deactivate($id);
        Auth::flash('success', 'User account deactivated.');
        $this->redirect('/users');
    }

    private function processAvatarUpload(array &$values, array &$errors): void
    {
        $values['avatar'] = null;
        if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] === UPLOAD_ERR_NO_FILE) {
            return;
        }

        $file = $_FILES['avatar'];
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            $errors[] = 'Avatar upload failed. Please choose the image again.';
            return;
        }

        if ((int) $file['size'] > 2 * 1024 * 1024) {
            $errors[] = 'Avatar image must not exceed 2 MB.';
            return;
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($extensions[$mime])) {
            $errors[] = 'Avatar must be a JPG, PNG or WEBP image.';
            return;
        }

        $directory = PUBLIC_PATH . '/uploads/avatars';
        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            $errors[] = 'Avatar storage directory could not be created.';
            return;
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
        if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $filename)) {
            $errors[] = 'Avatar image could not be saved.';
            return;
        }

        $values['avatar'] = 'uploads/avatars/' . $filename;
    }

    private function checkCsrf(): void
    {
        if (!Auth::verifyCsrf($_POST['_token'] ?? null)) {
            $this->abort(419, 'Invalid security token.');
        }
    }

    private function validatedInput(bool $requirePassword): array
    {
        $values = [
            'user_name' => trim((string) ($_POST['user_name'] ?? '')),
            'full_name' => trim((string) ($_POST['full_name'] ?? '')),
            'user_role' => strtoupper(trim((string) ($_POST['user_role'] ?? 'USER'))),
            'password' => (string) ($_POST['password'] ?? ''),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];

        $errors = [];
        if ($values['user_name'] === '' || strlen($values['user_name']) > 100) {
            $errors[] = 'Username is required and must not exceed 100 characters.';
        } elseif (!preg_match('/^[A-Za-z0-9._-]+$/', $values['user_name'])) {
            $errors[] = 'Username may contain letters, numbers, dots, underscores and hyphens only.';
        }

        if ($values['full_name'] === '' || mb_strlen($values['full_name']) > 255) {
            $errors[] = 'Full name is required and must not exceed 255 characters.';
        }

        if (!in_array($values['user_role'], self::ROLES, true)) {
            $errors[] = 'Select a valid user role.';
        }

        if ($requirePassword && strlen($values['password']) < 10) {
            $errors[] = 'Password must contain at least 10 characters.';
        } elseif ($values['password'] !== '' && strlen($values['password']) < 10) {
            $errors[] = 'A new password must contain at least 10 characters.';
        }

        return ['values' => $values, 'errors' => $errors];
    }
}
