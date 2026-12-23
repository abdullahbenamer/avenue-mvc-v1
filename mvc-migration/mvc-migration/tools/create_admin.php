<?php
declare(strict_types=1);

/**
 * Run from a terminal, not through a browser:
 * php tools/create_admin.php
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI only.\n");
}

require_once dirname(__DIR__) . '/config/app.php';
require_once APP_PATH . '/Core/Database.php';

function ask(string $label): string
{
    fwrite(STDOUT, $label);
    return trim((string) fgets(STDIN));
}

$username = ask('Administrator username: ');
$fullName = ask('Administrator full name: ');
fwrite(STDOUT, 'Administrator password (minimum 10 characters): ');
$password = trim((string) fgets(STDIN));

if ($username === '' || !preg_match('/^[A-Za-z0-9._-]{1,100}$/', $username)) {
    exit("Invalid username. Use letters, numbers, dot, underscore or hyphen.\n");
}
if ($fullName === '' || mb_strlen($fullName) > 255) {
    exit("A valid full name is required.\n");
}
if (strlen($password) < 10) {
    exit("Password must contain at least 10 characters.\n");
}

try {
    $db = Database::connection();
    $check = $db->query("SELECT COUNT(*) FROM users WHERE user_role = 'ADMIN' AND is_active = 1");
    if ((int) $check->fetchColumn() > 0) {
        exit("An active administrator already exists. Use User Management to add accounts.\n");
    }

    $statement = $db->prepare(
        "INSERT INTO users (user_name, full_name, user_role, user_password, is_active)
         VALUES (:username, :full_name, 'ADMIN', :password, 1)"
    );
    $statement->execute([
        'username' => $username,
        'full_name' => $fullName,
        'password' => password_hash($password, PASSWORD_DEFAULT),
    ]);

    fwrite(STDOUT, "Administrator account created successfully.\n");
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        exit("That username already exists.\n");
    }
    throw $e;
}
