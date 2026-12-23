<?php
declare(strict_types=1);

/**
 * Create the first administrator using the existing users and roles tables.
 * Run from Windows Command Prompt:
 * D:\xampp\php\php.exe D:\xampp\htdocs\avenue-mvc-v1\mvc-migration\tools\create_admin.php
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("This script can only be run from the command line.\n");
}

require_once dirname(__DIR__) . '/config/app.php';
require_once APP_PATH . '/Core/Database.php';

function prompt(string $label): string
{
    fwrite(STDOUT, $label);
    return trim((string) fgets(STDIN));
}

$username = prompt('Administrator username: ');
$fullName = prompt('Administrator full name: ');

fwrite(STDOUT, 'Administrator password (input will be visible): ');
$password = rtrim((string) fgets(STDIN), "\r\n");

if ($username === '' || $fullName === '' || $password === '') {
    fwrite(STDERR, "Username, full name, and password are required.\n");
    exit(1);
}

if (strlen($username) > 100 || strlen($fullName) > 255) {
    fwrite(STDERR, "Username or full name exceeds the database column limit.\n");
    exit(1);
}

if (strlen($password) < 4) {
    fwrite(STDERR, "Use a password of at least 4 characters.\n");
    exit(1);
}

try {
    $pdo = Database::connection();

    $roleStatement = $pdo->prepare(
        "SELECT role_id FROM roles WHERE role_code = 'ADMIN' AND is_active = 1 LIMIT 1"
    );
    $roleStatement->execute();
    $adminRoleId = $roleStatement->fetchColumn();

    if ($adminRoleId === false) {
        fwrite(STDERR, "An active ADMIN role was not found in the roles table.\n");
        exit(1);
    }

    $countStatement = $pdo->prepare(
        'SELECT COUNT(*) FROM users WHERE role_id = :role_id AND is_active = 1'
    );
    $countStatement->execute(['role_id' => (int) $adminRoleId]);

    if ((int) $countStatement->fetchColumn() > 0) {
        fwrite(STDERR, "An active administrator already exists. No account was created.\n");
        exit(1);
    }

    $insert = $pdo->prepare(
        'INSERT INTO users (role_id, username, password_hash, full_name, preferred_language, is_active)
         VALUES (:role_id, :username, :password_hash, :full_name, :preferred_language, 1)'
    );

    $insert->execute([
        'role_id' => (int) $adminRoleId,
        'username' => $username,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'full_name' => $fullName,
        'preferred_language' => 'en',
    ]);

    fwrite(STDOUT, "Administrator account created successfully.\n");
    fwrite(STDOUT, "User ID: " . $pdo->lastInsertId() . "\n");
    fwrite(STDOUT, "You can now sign in at: " . rtrim(BASE_URL, '/') . "/login\n");
} catch (PDOException $exception) {
    fwrite(STDERR, "Database error: " . $exception->getMessage() . "\n");
    exit(1);
}
