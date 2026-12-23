<?php declare(strict_types=1);

$pageTitle = $title ?? 'Administrator Access Test';
$user = $user ?? [];
$userName = $user['full_name'] ?? $user['username'] ?? 'Administrator';
$roleName = $user['role_name'] ?? 'Administrator';
$roleCode = $user['role_code'] ?? 'ADMIN';
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<main class="container py-5">

    <div class="alert alert-success">
        <h1 class="h4">Administrator access verified</h1>
        <p class="mb-0">
            The authorization guard allowed this request because
            your role code is ADMIN.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <p>
                <strong>User:</strong>
                <?= htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') ?>
            </p>

            <p>
                <strong>Role:</strong>
                <?= htmlspecialchars($roleName, ENT_QUOTES, 'UTF-8') ?>
                (<?= htmlspecialchars($roleCode, ENT_QUOTES, 'UTF-8') ?>)
            </p>

            <a class="btn btn-primary"
               href="<?= htmlspecialchars(rtrim(BASE_URL, '/') . '/', ENT_QUOTES, 'UTF-8') ?>">
                Back to dashboard
            </a>

        </div>
    </div>

</main>

</body>
</html>
