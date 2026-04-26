<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_auth();

$errors = [];

if (is_post()) {
    verify_csrf_or_fail();
    $errors = validate_blog($_POST);

    if (!$errors) {
        $pdo = db();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare("
                INSERT INTO blogs (user_id, title, source_url, category, content, created_at, updated_at)
                VALUES (:user_id, :title, :source_url, :category, :content, NOW(), NOW())
            ");

            $stmt->execute([
                'user_id'    => current_user()['id'],
                'title'      => trim($_POST['title']),
                'source_url' => trim($_POST['source_url']),
                'category'   => $_POST['category'],
                'content'    => trim($_POST['content']),
            ]);

            $blogId = (int) $pdo->lastInsertId();
            $imagePaths = upload_blog_images($_FILES['images']);

            $imgStmt = $pdo->prepare("INSERT INTO blog_images (blog_id, image_path) VALUES (:blog_id, :image_path)");
            foreach ($imagePaths as $path) {
                $imgStmt->execute([
                    'blog_id' => $blogId,
                    'image_path' => $path,
                ]);
            }

            $pdo->commit();
            flash('success', 'تمت إضافة المدونة بنجاح.');
            redirect('my_blogs.php');
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors[] = 'فشل حفظ المدونة: ' . $e->getMessage();
        }
    }
}

$pageTitle = 'إضافة مدونة';
$categories = blog_categories();
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<div class="app-shell">
    <?php require __DIR__ . '/includes/navbar.php'; ?>

    <main class="content-area">
        <section class="section-header">
            <div>
                <p class="eyebrow">إضافة مدونة</p>
                <h2>إضافة مدونة جديدة</h2>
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
                <input id="title" name="title" type="text" value="<?= e(old('title')) ?>" required>
            </div>

            <div class="form-group">
                <label for="source_url">رابط مصدر المدونة</label>
                <input id="source_url" name="source_url" type="url" value="<?= e(old('source_url')) ?>" required>
            </div>

            <div class="form-group">
                <label>مجال المدونة</label>
                <div class="radio-grid">
                    <?php foreach ($categories as $value => $label): ?>
                        <label class="radio-card">
                            <input type="radio" name="category" value="<?= e($value) ?>" <?= old('category') === $value ? 'checked' : '' ?> required>
                            <span><?= e($label) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="form-group full-width">
                <label for="content">محتوى المدونة</label>
                <textarea id="content" name="content" rows="10" required><?= e(old('content')) ?></textarea>
            </div>

            <div class="form-group full-width">
                <label for="images">رفع صور خاصة بالمدونة</label>
                <input id="images" name="images[]" type="file" multiple accept=".jpg,.jpeg,.png,.gif,.webp" required>
                <small class="helper-text">يمكنك رفع أكثر من صورة، وستُستخدم أول صورة كصورة غلاف.</small>
            </div>

            <div class="form-actions full-width">
                <button class="btn btn-primary" type="submit">إرسال</button>
                <button class="btn btn-secondary" type="reset">إعادة تعيين</button>
            </div>
        </form>
    </main>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>