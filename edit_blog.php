<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_auth();

$blogId = (int) ($_GET['id'] ?? 0);
$blog = fetch_blog_with_images($blogId);

if (!$blog) {
    flash('error', 'المدونة المطلوبة غير موجودة.');
    redirect('my_blogs.php');
}

if ((int) $blog['user_id'] !== (int) current_user()['id']) {
    flash('error', 'غير مسموح لك بتعديل هذه المدونة.');
    redirect('my_blogs.php');
}

$errors = [];

if (is_post()) {
    verify_csrf_or_fail();
    $errors = validate_blog($_POST, true);

    if (!$errors) {
        $pdo = db();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare("
                UPDATE blogs
                SET title = :title,
                    source_url = :source_url,
                    category = :category,
                    content = :content,
                    updated_at = NOW()
                WHERE id = :id AND user_id = :user_id
            ");

            $stmt->execute([
                'id'         => $blogId,
                'user_id'    => current_user()['id'],
                'title'      => trim($_POST['title']),
                'source_url' => trim($_POST['source_url']),
                'category'   => $_POST['category'],
                'content'    => trim($_POST['content']),
            ]);

            $newPaths = upload_blog_images($_FILES['images']);
            if ($newPaths) {
                $imgStmt = $pdo->prepare("INSERT INTO blog_images (blog_id, image_path) VALUES (:blog_id, :image_path)");
                foreach ($newPaths as $path) {
                    $imgStmt->execute([
                        'blog_id' => $blogId,
                        'image_path' => $path,
                    ]);
                }
            }

            $pdo->commit();
            flash('success', 'تم تحديث المدونة بنجاح.');
            redirect('my_blogs.php');
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors[] = 'فشل تحديث المدونة: ' . $e->getMessage();
        }
    }
}

$pageTitle = 'تعديل المدونة';
$categories = blog_categories();
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<div class="app-shell">
    <?php require __DIR__ . '/includes/navbar.php'; ?>

    <main class="content-area">
        <section class="section-header">
            <div>
                <p class="eyebrow">تعديل</p>
                <h2>تعديل المدونة</h2>
            </div>
        </section>

        <?php if ($errors): ?>
            <div class="alert error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form class="panel form-panel" method="post" enctype="multipart/form-data" data-blog-form>
            <?= csrf_input() ?>

            <div class="form-group">
                <label for="title">عنوان المدونة</label>
                <input id="title" name="title" type="text" value="<?= e($_POST['title'] ?? $blog['title']) ?>" required>
            </div>

            <div class="form-group">
                <label for="source_url">رابط مصدر المدونة</label>
                <input id="source_url" name="source_url" type="url" value="<?= e($_POST['source_url'] ?? $blog['source_url']) ?>" required>
            </div>

            <div class="form-group">
                <label>مجال المدونة</label>
                <div class="radio-grid">
                    <?php $currentCategory = $_POST['category'] ?? $blog['category']; ?>
                    <?php foreach ($categories as $value => $label): ?>
                        <label class="radio-card">
                            <input type="radio" name="category" value="<?= e($value) ?>" <?= $currentCategory === $value ? 'checked' : '' ?> required>
                            <span><?= e($label) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="form-group full-width">
                <label for="content">محتوى المدونة</label>
                <textarea id="content" name="content" rows="10" required><?= e($_POST['content'] ?? $blog['content']) ?></textarea>
            </div>

            <div class="form-group full-width">
                <label for="images">إضافة صور جديدة (اختياري)</label>
                <input id="images" name="images[]" type="file" multiple accept=".jpg,.jpeg,.png,.gif,.webp">
                <small class="helper-text">يمكنك إضافة صور جديدة دون حذف الصور الحالية.</small>
            </div>

            <?php if (!empty($blog['images'])): ?>
                <div class="existing-images full-width">
                    <?php foreach ($blog['images'] as $image): ?>
                        <img src="<?= e(app_url($image['image_path'])) ?>" alt="صورة المدونة" class="gallery-image small">
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="form-actions full-width">
                <button class="btn btn-primary" type="submit">تحديث</button>
                <a class="btn btn-secondary" href="<?= e(app_url('my_blogs.php')) ?>">إلغاء</a>
            </div>
        </form>
    </main>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>