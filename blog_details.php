<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_auth();

$blogId = (int) ($_GET['id'] ?? 0);
$blog = fetch_blog_with_images($blogId);

if (!$blog) {
    flash('error', 'المدونة المطلوبة غير موجودة.');
    redirect('all_blogs.php');
}

$pageTitle = 'تفاصيل المدونة';
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<div class="app-shell">
    <?php require __DIR__ . '/includes/navbar.php'; ?>

    <main class="content-area">
        <article class="panel details-panel">
            <div class="section-header">
                <div>
                    <p class="eyebrow">التفاصيل</p>
                    <h2><?= e($blog['title']) ?></h2>
                </div>
                <span class="category-badge"><?= e(blog_categories()[$blog['category']] ?? $blog['category']) ?></span>
            </div>

            <div class="meta-grid">
                <div><strong>الكاتب:</strong> <?= e($blog['first_name'] . ' ' . $blog['last_name']) ?></div>
                <div><strong>اسم الدخول:</strong> @<?= e($blog['log_name']) ?></div>
                <div><strong>تاريخ الإنشاء:</strong> <?= e(format_date($blog['created_at'])) ?></div>
                <div><strong>المصدر:</strong> <a href="<?= e($blog['source_url']) ?>" target="_blank" rel="noreferrer"><?= e($blog['source_url']) ?></a></div>
            </div>

            <?php if (!empty($blog['images'])): ?>
                <section class="gallery-grid">
                    <?php foreach ($blog['images'] as $image): ?>
                        <img src="<?= e(app_url($image['image_path'])) ?>" alt="<?= e($blog['title']) ?>" class="gallery-image">
                    <?php endforeach; ?>
                </section>
            <?php endif; ?>

            <div class="blog-content prose">
                <?= nl2br(e($blog['content'])) ?>
            </div>
        </article>
    </main>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>