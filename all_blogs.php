<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_auth();

$blogs = fetch_all_blogs();
$pageTitle = 'جميع المدونات';
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<div class="app-shell">
    <?php require __DIR__ . '/includes/navbar.php'; ?>

    <main class="content-area">
        <section class="section-header">
            <div>
                <p class="eyebrow">جميع المدونات</p>
                <h2>جميع المدونات</h2>
            </div>
            <span class="count-chip"><?= count($blogs) ?> مدونة</span>
        </section>

        <?php if (!$blogs): ?>
            <div class="empty-state">
                <h3>لا توجد مدونات بعد</h3>
                <p>ابدأ بإضافة أول مدونة، فالمشهد الحالي هادئ أكثر من اللازم.</p>
            </div>
        <?php else: ?>
            <section class="blog-grid">
                <?php foreach ($blogs as $blog): ?>
                    <article class="blog-card">
                        <div class="blog-image-wrap">
                            <img
                                src="<?= e(app_url($blog['cover_image'] ?: 'assets/images/placeholder-blog.svg')) ?>"
                                alt="<?= e($blog['title']) ?>"
                                class="blog-image"
                            >
                        </div>

                        <div class="blog-card-body">
                            <span class="category-badge"><?= e(blog_categories()[$blog['category']] ?? $blog['category']) ?></span>
                            <h3><?= e($blog['title']) ?></h3>
                            <p class="card-meta">
                                <?= e($blog['author_name']) ?> • <?= e(format_date($blog['created_at'])) ?>
                            </p>
                            <a class="btn btn-primary btn-small" href="<?= e(app_url('blog_details.php?id=' . (int)$blog['id'])) ?>">
                                التفاصيل
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>