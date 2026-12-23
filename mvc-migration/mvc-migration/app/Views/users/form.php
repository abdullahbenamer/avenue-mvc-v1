<?php
$isArabic = ($_SESSION['lang'] ?? 'en') === 'ar';
$isEdit = !empty($user['user_id']);
$action = $isEdit ? BASE_URL . '/users/' . (int)$user['user_id'] . '/update' : BASE_URL . '/users';
?>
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
    <a class="btn btn-sm btn-outline-light" href="<?= BASE_URL ?>/users"><?= $isArabic ? 'العودة للمستخدمين' : 'Back to Users' ?></a>
</nav>
<main class="container py-4" style="max-width:760px">
    <h1 class="h3 text-uppercase mb-4"><?= $isArabic ? ($isEdit ? 'تعديل مستخدم' : 'إضافة مستخدم') : htmlspecialchars($title) ?></h1>

    <?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>

    <form method="post" enctype="multipart/form-data" action="<?= htmlspecialchars($action) ?>" class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <input type="hidden" name="_token" value="<?= htmlspecialchars($csrfToken) ?>">
            <div class="mb-3">
                <label class="form-label"><?= $isArabic ? 'اسم المستخدم' : 'Username' ?></label>
                <input class="form-control" name="user_name" maxlength="100" required value="<?= htmlspecialchars($user['user_name'] ?? '') ?>">
                <div class="form-text"><?= $isArabic ? 'أحرف إنجليزية وأرقام ونقطة وشرطة مسموحة.' : 'Use letters, numbers, dot, underscore or hyphen.' ?></div>
            </div>
            <div class="mb-3">
                <label class="form-label"><?= $isArabic ? 'الاسم الكامل' : 'Full Name' ?></label>
                <input class="form-control" name="full_name" maxlength="255" required value="<?= htmlspecialchars($user['full_name'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label"><?= $isArabic ? 'الصورة الشخصية' : 'Avatar' ?></label>
                <?php if (!empty($user['avatar'])): ?>
                    <div class="mb-2"><img src="<?= BASE_URL . '/' . htmlspecialchars($user['avatar']) ?>" alt="Current avatar" width="64" height="64" class="rounded-circle object-fit-cover"></div>
                <?php endif; ?>
                <input type="file" class="form-control" name="avatar" accept="image/jpeg,image/png,image/webp">
                <div class="form-text"><?= $isArabic ? 'اختياري: JPG أو PNG أو WEBP، بحد أقصى 2 ميجابايت.' : 'Optional: JPG, PNG or WEBP; maximum 2 MB.' ?></div>
            </div>
            <div class="mb-3">
                <label class="form-label"><?= $isArabic ? 'الدور الوظيفي' : 'Role' ?></label>
                <select class="form-select" name="user_role" required>
                    <?php foreach ($roles as $role): ?>
                        <option value="<?= $role ?>" <?= ($user['user_role'] ?? 'USER') === $role ? 'selected' : '' ?>><?= $role ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label"><?= $isArabic ? ($isEdit ? 'كلمة مرور جديدة (اختياري)' : 'كلمة المرور') : ($isEdit ? 'New Password (optional)' : 'Password') ?></label>
                <input type="password" class="form-control" name="password" minlength="10" <?= $isEdit ? '' : 'required' ?> autocomplete="new-password">
                <div class="form-text"><?= $isArabic ? '10 أحرف على الأقل. اتركه فارغاً للاحتفاظ بكلمة المرور الحالية.' : 'At least 10 characters. Leave blank to keep the current password.' ?></div>
            </div>
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" <?= !isset($user['is_active']) || (int)$user['is_active'] === 1 ? 'checked' : '' ?>>
                <label class="form-check-label" for="is_active"><?= $isArabic ? 'حساب نشط' : 'Active account' ?></label>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary" type="submit"><?= $isArabic ? 'حفظ' : 'Save User' ?></button>
                <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>/users"><?= $isArabic ? 'إلغاء' : 'Cancel' ?></a>
            </div>
        </div>
    </form>
</main>
</body></html>
