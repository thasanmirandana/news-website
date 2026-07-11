<?php
require_once 'includes/auth.php';
require_once '../config/db.php';
require_once '../includes/functions.php';

$pageTitle = 'Edit Article';
$id        = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: articles.php'); exit; }

$article = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
$article->execute([$id]);
$article = $article->fetch();
if (!$article) { header('Location: articles.php'); exit; }

$cats   = getCategories($pdo);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = trim($_POST['title']   ?? '');
    $content = trim($_POST['content'] ?? '');
    $excerpt = trim($_POST['excerpt'] ?? '');
    $catId   = (int)($_POST['category_id'] ?? 0);
    $status  = in_array($_POST['status'] ?? '', ['published', 'draft']) ? $_POST['status'] : 'draft';

    if (empty($title))   $errors[] = 'Title is required.';
    if (empty($content)) $errors[] = 'Content is required.';

    $imageName = $article['image'];

    if (!empty($_FILES['image']['name'])) {
        $ext     = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array($ext, $allowed)) {
            $errors[] = 'Invalid image type.';
        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $errors[] = 'Image must be under 5MB.';
        } else {
            $uploadDir = __DIR__ . '/../assets/uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $newName = uniqid('img_') . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $newName)) {
                if ($imageName && file_exists($uploadDir . $imageName)) {
                    unlink($uploadDir . $imageName);
                }
                $imageName = $newName;
            } else {
                $errors[] = 'Failed to upload image.';
            }
        }
    }

    if (empty($errors)) {
        $slug = slugify($title);
        $dup  = $pdo->prepare("SELECT id FROM articles WHERE slug = ? AND id != ?");
        $dup->execute([$slug, $id]);
        if ($dup->fetch()) $slug .= '-' . time();

        $stmt = $pdo->prepare("
            UPDATE articles
            SET title=?, slug=?, content=?, excerpt=?, image=?, category_id=?, status=?, updated_at=NOW()
            WHERE id=?
        ");
        $stmt->execute([
            $title, $slug, $content, $excerpt ?: null,
            $imageName, $catId ?: null, $status, $id
        ]);
        $_SESSION['success'] = 'Article updated successfully.';
        header('Location: articles.php');
        exit;
    }
}

include 'includes/layout.php';
?>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger alert-dismissible fade show mb-3">
    <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="admin-card">
                <div class="admin-card-header"><h6>Edit Article Content</h6></div>
                <div class="admin-card-body">
                    <div class="mb-3">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" class="form-control"
                            value="<?= htmlspecialchars($_POST['title'] ?? $article['title']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Excerpt</label>
                        <textarea name="excerpt" class="form-control" rows="2"><?= htmlspecialchars($_POST['excerpt'] ?? $article['excerpt'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Content *</label>
                        <textarea name="content" class="form-control" rows="16"><?= htmlspecialchars($_POST['content'] ?? $article['content']) ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card mb-3">
                <div class="admin-card-header"><h6>Publish</h6></div>
                <div class="admin-card-body">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="draft"     <?= (($_POST['status'] ?? $article['status']) === 'draft')     ? 'selected' : '' ?>>Draft</option>
                            <option value="published" <?= (($_POST['status'] ?? $article['status']) === 'published') ? 'selected' : '' ?>>Published</option>
                        </select>
                    </div>
                    <div style="font-size:12px;color:var(--muted);margin-bottom:12px">
                        Last updated: <?= date('M d, Y H:i', strtotime($article['updated_at'])) ?>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn-primary-custom justify-content-center">
                            <i class="bi bi-check2"></i> Save Changes
                        </button>
                        <a href="articles.php" class="btn btn-sm btn-outline-secondary text-center">Cancel</a>
                    </div>
                </div>
            </div>

            <div class="admin-card mb-3">
                <div class="admin-card-header"><h6>Category</h6></div>
                <div class="admin-card-body">
                    <select name="category_id" class="form-select">
                        <option value="">Select Category</option>
                        <?php foreach ($cats as $c): ?>
                        <option value="<?= $c['id'] ?>"
                            <?= (($_POST['category_id'] ?? $article['category_id']) == $c['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="admin-card">
                <div class="admin-card-header"><h6>Featured Image</h6></div>
                <div class="admin-card-body">
                    <?php if ($article['image']): ?>
                    <img src="<?= getArticleImageUrl($article['image']) ?>" alt="Current image"
                        style="width:100%;height:140px;object-fit:cover;border-radius:6px;margin-bottom:10px">
                    <?php endif; ?>
                    <label class="form-label" style="font-size:12px">Replace Image</label>
                    <input type="file" name="image" id="imageInput" class="form-control form-control-sm" accept="image/*">
                    <img id="imagePreview" src="" alt="Preview">
                    <div style="font-size:11px;color:var(--muted);margin-top:6px">Leave empty to keep current image.</div>
                </div>
            </div>
        </div>
    </div>
</form>

<?php include 'includes/layout-end.php'; ?>
