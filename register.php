<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_guest();

$errors = [];

if (is_post()) {
    verify_csrf_or_fail();
    $errors = validate_registration($_POST);

    if (!$errors) {
        $checkStmt = db()->prepare("SELECT COUNT(*) AS total FROM users WHERE log_name = :log_name OR email = :email");
        $checkStmt->execute([
            'log_name' => trim($_POST['log_name']),
            'email' => trim($_POST['email']),
        ]);
        $exists = (int) ($checkStmt->fetch()['total'] ?? 0);

        if ($exists > 0) {
            $errors[] = 'اسم الدخول أو البريد الإلكتروني مستخدم مسبقًا.';
        } else {
            $stmt = db()->prepare("
                INSERT INTO users (first_name, last_name, log_name, email, password_hash, created_at)
                VALUES (:first_name, :last_name, :log_name, :email, :password_hash, NOW())
            ");

            $stmt->execute([
                'first_name'    => trim($_POST['first_name']),
                'last_name'     => trim($_POST['last_name']),
                'log_name'      => trim($_POST['log_name']),
                'email'         => trim($_POST['email']),
                'password_hash' => password_hash($_POST['password'], PASSWORD_DEFAULT),
            ]);

            flash('success', 'تم إنشاء الحساب بنجاح. يمكنك تسجيل الدخول الآن.');
            redirect('login.php');
        }
    }
}

$pageTitle = 'إنشاء حساب';
require __DIR__ . '/includes/head.php';
?>
<div class="auth-page">
    <div class="auth-card large">
        <div class="auth-card-header">
            <p class="eyebrow">إنشاء حساب</p>
            <h2>إنشاء حساب جديد</h2>
            <p class="subtle-text">تتضمن صفحة التسجيل تحققًا كاملًا من صحة المدخلات كما هو مطلوب.</p>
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

        <form method="post" class="auth-form two-columns">
            <?= csrf_input() ?>

            <div class="form-group">
                <label for="first_name">الاسم الأول</label>
                <input id="first_name" name="first_name" type="text" value="<?= e(old('first_name')) ?>" required>
            </div>

            <div class="form-group">
                <label for="last_name">الاسم الأخير</label>
                <input id="last_name" name="last_name" type="text" value="<?= e(old('last_name')) ?>" required>
            </div>

            <div class="form-group">
                <label for="log_name">اسم الدخول</label>
                <input id="log_name" name="log_name" type="text" value="<?= e(old('log_name')) ?>" required>
            </div>

            <div class="form-group">
                <label for="email">البريد الإلكتروني</label>
                <input id="email" name="email" type="email" value="<?= e(old('email')) ?>" required>
            </div>

            <div class="form-group">
                <label for="password">كلمة المرور</label>
                <input id="password" name="password" type="password" required>
            </div>

            <div class="form-group">
                <label for="re_password">تأكيد كلمة المرور</label>
                <input id="re_password" name="re_password" type="password" required>
            </div>

            <div class="form-actions full-width">
                <button class="btn btn-primary" type="submit">إرسال</button>
                <button class="btn btn-secondary" type="reset">إعادة تعيين</button>
            </div>

            <p class="auth-footer-text full-width">
                لديك حساب بالفعل؟ <a href="<?= e(app_url('login.php')) ?>">العودة إلى تسجيل الدخول</a>
            </p>
        </form>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>