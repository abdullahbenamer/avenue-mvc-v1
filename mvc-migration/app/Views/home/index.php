<?php
declare(strict_types=1);
$user = $user ?? [];
?>
<!doctype html>
<html lang="<?= htmlspecialchars($user['preferred_language'] ?? 'en', ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? APP_NAME, ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= htmlspecialchars(rtrim(BASE_URL, '/') . '/', ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?>
        </a>
        <div class="d-flex align-items-center gap-3 text-white">
            <img src="<?= htmlspecialchars($avatarUrl, ENT_QUOTES, 'UTF-8') ?>"
                 alt="User avatar" width="38" height="38" class="rounded-circle"
                 style="object-fit:cover">
            <span><?= htmlspecialchars($user['full_name'] ?: $user['username'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
            <form method="post" action="<?= htmlspecialchars(rtrim(BASE_URL, '/') . '/logout', ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <button class="btn btn-outline-light btn-sm" type="submit">Logout</button>
            </form>
        </div>
    </div>
</nav>

<main class="container py-5">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h1 class="h3">Welcome, <?= htmlspecialchars($user['full_name'] ?: $user['username'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h1>
            <p class="text-secondary mb-1">You are successfully signed in.</p>
            <p class="mb-0">
                Role: <strong><?= htmlspecialchars($user['role_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></strong>
                <span class="text-secondary">(<?= htmlspecialchars($user['role_code'], ENT_QUOTES, 'UTF-8') ?>)</span>
            </p>
        </div>
    </div>
</main>
</body>
</html>
