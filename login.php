<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_guest();

$errors = [];

if (is_post()) {
    verify_csrf_or_fail();
    $errors = validate_login($_POST);

    if (!$errors) {
        $stmt = db()->prepare("SELECT * FROM users WHERE log_name = :log_name");
        $stmt->execute(['log_name' => trim($_POST['log_name'])]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($_POST['password'], $user['password_hash'])) {
            $errors[] = 'بيانات الدخول غير صحيحة.';
        } else {
            login_user($user);
            flash('success', 'تم تسجيل الدخول بنجاح.');
            redirect('home.php');
        }
    }
}

$pageTitle = 'تسجيل الدخول';
require __DIR__ . '/includes/head.php';
?>
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-card-header">
            <p class="eyebrow">مرحبًا بعودتك</p>
            <h2>تسجيل الدخول</h2>
            <p class="subtle-text">لن تتمكن من دخول الموقع قبل أن تثبت هويتك، فالنظام لا يفتح بابه لأي عابر.</p>
        </div>

        <?php foreach (get_flashes() as $flash): ?>
            <div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endforeach; ?>

        <?php if ($errors): ?>
            <div class="alert error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" class="auth-form">
            <?= csrf_input() ?>
            <div class="form-group">
                <label for="log_name">اسم الدخول</label>
                <input id="log_name" name="log_name" type="text" value="<?= e(old('log_name')) ?>" required>
            </div>

            <div class="form-group">
                <label for="password">كلمة المرور</label>
                <input id="password" name="password" type="password" required>
            </div>

            <button class="btn btn-primary" type="submit">دخول</button>

            <p class="auth-footer-text">
                لا تملك حسابًا؟ <a href="<?= e(app_url('register.php')) ?>">إنشاء حساب / تسجيل</a>
            </p>
        </form>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>