<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_auth();

if (!is_post()) {
    redirect('my_blogs.php');
}

verify_csrf_or_fail();

$blogId = (int) ($_POST['id'] ?? 0);
$blog = fetch_blog_with_images($blogId);

if (!$blog) {
    flash('error', 'المدونة المطلوبة غير موجودة.');
    redirect('my_blogs.php');
}

if ((int) $blog['user_id'] !== (int) current_user()['id']) {
    flash('error', 'غير مسموح لك بحذف هذه المدونة.');
    redirect('my_blogs.php');
}

$pdo = db();
$pdo->beginTransaction();

try {
    $imagePaths = array_map(fn ($img) => $img['image_path'], $blog['images'] ?? []);

    $pdo->prepare("DELETE FROM blog_images WHERE blog_id = :blog_id")->execute(['blog_id' => $blogId]);
    $pdo->prepare("DELETE FROM blogs WHERE id = :id AND user_id = :user_id")->execute([
        'id' => $blogId,
        'user_id' => current_user()['id'],
    ]);

    $pdo->commit();
    remove_blog_image_files($imagePaths);
    flash('success', 'تم حذف المدونة بنجاح.');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    flash('error', 'فشل حذف المدونة: ' . $e->getMessage());
}

redirect('my_blogs.php');