<?php
declare(strict_types=1);
$error = $error ?? null;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Sign In', ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; display: grid; place-items: center; background: #f3f5f8; }
        .login-card { width: min(100% - 2rem, 420px); border: 0; border-radius: 1rem; }
        .brand-mark { width: 64px; height: 64px; object-fit: contain; }
    </style>
</head>
<body>
<main class="card shadow-sm login-card">
    <div class="card-body p-4 p-md-5">
        <div class="text-center mb-4">
            <img class="brand-mark mb-3" src="<?= htmlspecialchars(rtrim(BASE_URL, '/') . '/assets/images/default-avatar.svg', ENT_QUOTES, 'UTF-8') ?>" alt="">
            <h1 class="h4 mb-1"><?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="text-secondary mb-0">Sign in to your account</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars((string) $error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= htmlspecialchars(rtrim(BASE_URL, '/') . '/login', ENT_QUOTES, 'UTF-8') ?>" autocomplete="on">
            <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars(Auth::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">

            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input id="username" name="username" type="text" class="form-control form-control-lg"
                       value="<?= htmlspecialchars((string) ($_POST['username'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                       autocomplete="username" maxlength="100" required autofocus>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input id="password" name="password" type="password" class="form-control form-control-lg"
                       autocomplete="current-password" required>
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100">Sign In</button>
        </form>
    </div>
</main>
</body>
</html>
