<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_auth();

$pageTitle = 'من نحن';

$teamMembers = [
    ['name' => 'Saria Alsaqqa', 'student_id' => '202210418'],
    ['name' => 'Mohammad Almoslly', 'student_id' => '202210814'],
];

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<div class="app-shell">
    <?php require __DIR__ . '/includes/navbar.php'; ?>

    <main class="content-area">
        <section class="section-header">
            <div>
                <p class="eyebrow">من نحن</p>
                <h2>معلومات عن مجموعة المشروع</h2>
            </div>
        </section>

        <section class="info-grid">
            <?php foreach ($teamMembers as $member): ?>
                <article class="info-card">
                    <h3><?= e($member['name']) ?></h3>
                    <p>الرقم الجامعي: <?= e($member['student_id']) ?></p>
                </article>
            <?php endforeach; ?>
        </section>

        <section class="panel prose">
            <p>
                هذا المشروع عبارة عن مدونة إلكترونية متكاملة تشمل تسجيل الدخول، والتسجيل، وإدارة المدونات، ورفع الصور.
            </p>
        </section>
    </main>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>