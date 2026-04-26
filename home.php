<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_auth();

$user = current_user();
$pageTitle = 'Home';
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<div class="app-shell">
    <?php require __DIR__ . '/includes/navbar.php'; ?>

    <main class="content-area">
        <?php foreach (get_flashes() as $flash): ?>
            <div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endforeach; ?>

        <section class="hero-card">
            <div>
                <p class="eyebrow">Home</p>
                <h2>مرحباً <?= e($user['first_name']) ?>، هذه الصفحة الرئيسية</h2>
                <p class="lead-text">
                    هنا تبدأ الرحلة بعد تسجيل الدخول: تصفح كل المدونات، أضف مدونة جديدة، وعدّل مدوناتك أنت فقط.
                </p>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="<?= e(app_url('insert_blog.php')) ?>">إضافة مدونة</a>
                    <a class="btn btn-secondary" href="<?= e(app_url('all_blogs.php')) ?>">عرض جميع المدونات</a>
                </div>
            </div>

            <div class="hero-visual">
                <div class="orb orb-1"></div>
                <div class="orb orb-2"></div>
                <div class="hero-stat-card">
                    <span>Responsive</span>
                    <strong>Ready</strong>
                </div>
            </div>
        </section>

        <section class="info-grid">
            <article class="info-card">
                <h3>تصميم متجاوب</h3>
                <p>واجهة مرنة تعمل بشكل جميل على الشاشات الكبيرة وعند عرض 555px وما دون.</p>
            </article>
            <article class="info-card">
                <h3>تحقق من المدخلات</h3>
                <p>تم تطبيق validation على التسجيل، تسجيل الدخول، وإضافة/تعديل المدونات.</p>
            </article>
            <article class="info-card">
                <h3>رفع صور</h3>
                <p>يمكن رفع عدة صور للمدونة وحفظها داخل مجلد uploads مع تخزين المسارات في قاعدة البيانات.</p>
            </article>
        </section>
    </main>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
