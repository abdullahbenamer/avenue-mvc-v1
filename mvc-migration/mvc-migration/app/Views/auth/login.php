<?php
$lang = $_SESSION['lang'] ?? 'en';
$isArabic = $lang === 'ar';
?>
<!doctype html>
<html lang="<?= $isArabic ? 'ar' : 'en' ?>" dir="<?= $isArabic ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title) ?> | <?= htmlspecialchars(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{min-height:100vh;background:#f3f5f8;display:grid;place-items:center}
        .login-card{width:min(100% - 2rem,430px);border:0;border-radius:1rem}
        .brand{font-weight:800;letter-spacing:.04em}
        [dir=rtl] body{text-align:right}
    </style>
</head>
<body>
<main class="card shadow-sm login-card">
    <div class="card-body p-4 p-md-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <span class="brand"><?= htmlspecialchars(APP_NAME) ?></span>
            <div class="btn-group btn-group-sm">
                <a class="btn btn-outline-secondary" href="?lang=en">EN</a>
                <a class="btn btn-outline-secondary" href="?lang=ar">ع</a>
            </div>
        </div>
        <h1 class="h4 text-uppercase mb-1"><?= $isArabic ? 'تسجيل الدخول' : 'Sign In' ?></h1>
        <p class="text-secondary mb-4"><?= $isArabic ? 'أدخل بيانات حسابك للمتابعة.' : 'Enter your account details to continue.' ?></p>

        <?php if (!empty($flash)): ?>
            <div class="alert alert-<?= htmlspecialchars($flash['type']) === 'error' ? 'danger' : 'success' ?>">
                <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= BASE_URL ?>/login">
            <input type="hidden" name="_token" value="<?= htmlspecialchars(Auth::csrfToken()) ?>">
            <div class="mb-3">
                <label class="form-label"><?= $isArabic ? 'اسم المستخدم' : 'Username' ?></label>
                <input class="form-control form-control-lg" name="user_name" autocomplete="username" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label"><?= $isArabic ? 'كلمة المرور' : 'Password' ?></label>
                <input type="password" class="form-control form-control-lg" name="password" autocomplete="current-password" required>
            </div>
            <button class="btn btn-primary btn-lg w-100" type="submit"><?= $isArabic ? 'دخول' : 'Sign In' ?></button>
        </form>
    </div>
</main>
</body>
</html>
