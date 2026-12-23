<?php $isArabic = ($_SESSION['lang'] ?? 'en') === 'ar'; ?>
<!doctype html>
<html lang="<?= $isArabic ? 'ar' : 'en' ?>" dir="<?= $isArabic ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark px-3">
    <a class="navbar-brand" href="<?= BASE_URL ?>/"><?= htmlspecialchars(APP_NAME) ?></a>
    <div class="d-flex gap-2">
        <a class="btn btn-sm btn-outline-light" href="<?= BASE_URL ?>/"><?= $isArabic ? 'الرئيسية' : 'Dashboard' ?></a>
        <form method="post" action="<?= BASE_URL ?>/logout" class="m-0">
            <input type="hidden" name="_token" value="<?= htmlspecialchars($csrfToken) ?>">
            <button class="btn btn-sm btn-outline-warning"><?= $isArabic ? 'خروج' : 'Sign Out' ?></button>
        </form>
    </div>
</nav>
<main class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h1 class="h3 text-uppercase mb-1"><?= $isArabic ? 'إدارة المستخدمين' : 'User Management' ?></h1>
        <p class="text-secondary mb-0"><?= $isArabic ? 'إنشاء حسابات النظام وتعديلها وتعطيلها.' : 'Create, update and deactivate application accounts.' ?></p></div>
        <a class="btn btn-primary" href="<?= BASE_URL ?>/users/create"><?= $isArabic ? 'إضافة مستخدم' : 'Add User' ?></a>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : 'success' ?>"><?= htmlspecialchars($flash['message']) ?></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm"><div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr>
                <th><?= $isArabic ? 'الاسم الكامل' : 'Full Name' ?></th>
                <th><?= $isArabic ? 'اسم المستخدم' : 'Username' ?></th>
                <th><?= $isArabic ? 'الدور' : 'Role' ?></th>
                <th><?= $isArabic ? 'الحالة' : 'Status' ?></th>
                <th class="text-end"><?= $isArabic ? 'الإجراءات' : 'Actions' ?></th>
            </tr></thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= htmlspecialchars($user['full_name']) ?></td>
                    <td><?= htmlspecialchars($user['user_name']) ?></td>
                    <td><span class="badge text-bg-secondary"><?= htmlspecialchars($user['user_role']) ?></span></td>
                    <td>
                        <?php if ((int)$user['is_active']): ?><span class="badge text-bg-success"><?= $isArabic ? 'نشط' : 'Active' ?></span>
                        <?php else: ?><span class="badge text-bg-secondary"><?= $isArabic ? 'معطل' : 'Inactive' ?></span><?php endif; ?>
                    </td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-primary" href="<?= BASE_URL ?>/users/<?= (int)$user['user_id'] ?>/edit"><?= $isArabic ? 'تعديل' : 'Edit' ?></a>
                        <?php if ((int)$user['user_id'] !== (int)$currentUser['user_id'] && (int)$user['is_active']): ?>
                            <form method="post" action="<?= BASE_URL ?>/users/<?= (int)$user['user_id'] ?>/deactivate" class="d-inline" onsubmit="return confirm('Deactivate this account?')">
                                <input type="hidden" name="_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                <button class="btn btn-sm btn-outline-danger"><?= $isArabic ? 'تعطيل' : 'Deactivate' ?></button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$users): ?><tr><td colspan="5" class="text-center text-secondary py-4"><?= $isArabic ? 'لا يوجد مستخدمون.' : 'No users found.' ?></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div></div>
</main>
</body></html>
