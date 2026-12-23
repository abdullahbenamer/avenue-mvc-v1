<?php
$flash = $flash ?? null;
$lang = $_SESSION['lang'] ?? 'en';
$isArabic = $lang === 'ar';
?>
<!doctype html>
<html lang="<?= $isArabic ? 'ar' : 'en' ?>" dir="<?= $isArabic ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{background:#f5f6f8}.sidebar{min-height:100vh;background:#172235;color:#fff}
        .sidebar a{color:#dce4f0;text-decoration:none;display:block;padding:.7rem 1rem;border-radius:.5rem}
        .sidebar a:hover{background:#293950;color:#fff}.brand{font-weight:800;letter-spacing:.04em}
        .content{min-width:0}.topbar{background:#fff;border-bottom:1px solid #e7eaf0}
        @media(max-width:767.98px){.sidebar{min-height:auto}.sidebar .nav-links{display:flex;flex-wrap:wrap}}
        [dir=rtl] body{text-align:right}
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <aside class="col-md-3 col-lg-2 sidebar p-3">
            <div class="brand fs-5 mb-4"><?= htmlspecialchars(APP_NAME) ?></div>
            <nav class="nav-links">
                <a href="<?= BASE_URL ?>/"><?= $isArabic ? 'الرئيسية' : 'Dashboard' ?></a>
                <?php if ($currentUser['user_role'] === 'ADMIN'): ?>
                    <a href="<?= BASE_URL ?>/users"><?= $isArabic ? 'إدارة المستخدمين' : 'User Management' ?></a>
                <?php endif; ?>
            </nav>
        </aside>
        <main class="col-md-9 col-lg-10 content p-0">
            <header class="topbar px-3 px-lg-4 py-3 d-flex justify-content-between align-items-center">
                <div>
                    <strong><?= htmlspecialchars($currentUser['full_name']) ?></strong>
                    <span class="badge text-bg-secondary ms-2"><?= htmlspecialchars($currentUser['user_role']) ?></span>
                </div>
                <div class="d-flex gap-2 align-items-center">
                    <a class="btn btn-sm btn-outline-secondary" href="?lang=<?= $isArabic ? 'en' : 'ar' ?>"><?= $isArabic ? 'English' : 'العربية' ?></a>
                    <form method="post" action="<?= BASE_URL ?>/logout" class="m-0">
                        <input type="hidden" name="_token" value="<?= htmlspecialchars(Auth::csrfToken()) ?>">
                        <button class="btn btn-sm btn-outline-danger"><?= $isArabic ? 'خروج' : 'Sign Out' ?></button>
                    </form>
                </div>
            </header>
            <div class="p-3 p-lg-4">
                <?php if ($flash): ?>
                    <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : 'success' ?>">
                        <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>
                <h1 class="h3 text-uppercase"><?= $isArabic ? 'لوحة التحكم' : 'Dashboard' ?></h1>
                <p class="text-secondary"><?= $isArabic ? 'تم تسجيل الدخول بنجاح إلى نظام إدارة مركز التدريب.' : 'You are signed in to the Training Center Management System.' ?></p>
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-body">
                        <h2 class="h5"><?= $isArabic ? 'مرحباً' : 'Welcome' ?>، <?= htmlspecialchars($currentUser['full_name']) ?></h2>
                        <p class="mb-0 text-secondary"><?= $isArabic ? 'سيتم إضافة وحدات النظام تدريجياً إلى لوحة التحكم.' : 'Application modules will be added to this dashboard as development progresses.' ?></p>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
</body>
</html>
