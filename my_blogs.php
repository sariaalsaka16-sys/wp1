<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_auth();

$user = current_user();
$blogs = fetch_user_blogs((int) $user['id']);
$pageTitle = 'مدوناتي';
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<div class="app-shell">
    <?php require __DIR__ . '/includes/navbar.php'; ?>

    <main class="content-area">
        <?php foreach (get_flashes() as $flash): ?>
            <div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endforeach; ?>

        <section class="section-header">
            <div>
                <p class="eyebrow">مدوناتي</p>
                <h2>مدوناتي</h2>
            </div>
            <span class="count-chip"><?= count($blogs) ?> مدونة</span>
        </section>

        <?php if (!$blogs): ?>
            <div class="empty-state">
                <h3>لا تملك مدونات بعد</h3>
                <p>هذا أفضل وقت لكتابة أول منشور بدل ترك الصفحة حزينة بهذا الشكل.</p>
                <a class="btn btn-primary" href="<?= e(app_url('insert_blog.php')) ?>">إضافة مدونة</a>
            </div>
        <?php else: ?>
            <section class="list-stack">
                <?php foreach ($blogs as $blog): ?>
                    <article class="list-card">
                        <div class="list-card-main">
                            <img
                                src="<?= e(app_url($blog['cover_image'] ?: 'assets/images/placeholder-blog.svg')) ?>"
                                alt="<?= e($blog['title']) ?>"
                                class="list-thumb"
                            >
                            <div>
                                <h3><?= e($blog['title']) ?></h3>
                                <p class="card-meta">
                                    <?= e(blog_categories()[$blog['category']] ?? $blog['category']) ?> • <?= e(format_date($blog['created_at'])) ?>
                                </p>
                                <p class="card-link-preview"><?= e($blog['source_url']) ?></p>
                            </div>
                        </div>

                        <div class="list-card-actions">
                            <a class="btn btn-secondary btn-small" href="<?= e(app_url('blog_details.php?id=' . (int)$blog['id'])) ?>">التفاصيل</a>
                            <a class="btn btn-primary btn-small" href="<?= e(app_url('edit_blog.php?id=' . (int)$blog['id'])) ?>">تعديل</a>
                            <form method="post" action="<?= e(app_url('delete_blog.php')) ?>" onsubmit="return confirm('هل أنت متأكد من حذف هذه المدونة؟');">
                                <?= csrf_input() ?>
                                <input type="hidden" name="id" value="<?= (int) $blog['id'] ?>">
                                <button class="btn btn-danger btn-small" type="submit">حذف</button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>