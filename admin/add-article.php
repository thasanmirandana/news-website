<?php
require_once 'includes/auth.php';
require_once '../config/db.php';
require_once '../includes/functions.php';

$pageTitle = 'Add Article';
$cats      = getCategories($pdo);
$errors    = [];
$success   = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = trim($_POST['title']   ?? '');
    $content = trim($_POST['content'] ?? '');
    $excerpt = trim($_POST['excerpt'] ?? '');
    $catId   = (int)($_POST['category_id'] ?? 0);
    $status  = in_array($_POST['status'] ?? '', ['published', 'draft']) ? $_POST['status'] : 'draft';
    $slug    = slugify($title);

    if (empty($title))   $errors[] = 'Title is required.';
    if (empty($content)) $errors[] = 'Content is required.';

    if (empty($errors)) {
        $existing = $pdo->prepare("SELECT id FROM articles WHERE slug = ?");
        $existing->execute([$slug]);
        if ($existing->fetch()) {
            $slug .= '-' . time();
        }
    }

    $imageName = null;
    if (!empty($_FILES['image']['name'])) {
        $ext       = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed   = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array($ext, $allowed)) {
            $errors[] = 'Invalid image type. Allowed: jpg, jpeg, png, gif, webp.';
        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $errors[] = 'Image must be under 5MB.';
        } else {
            $uploadDir = __DIR__ . '/../assets/uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $imageName = uniqid('img_') . '.' . $ext;
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName)) {
                $errors[] = 'Failed to upload image.';
                $imageName = null;
            }
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO articles (title, slug, content, excerpt, image, category_id, author_id, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $title, $slug, $content, $excerpt ?: null,
            $imageName, $catId ?: null, $_SESSION['admin_id'], $status
        ]);
        $_SESSION['success'] = 'Article published successfully.';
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
                <div class="admin-card-header"><h6>Article Content</h6></div>
                <div class="admin-card-body">
                    <div class="mb-3">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" class="form-control" placeholder="Enter article title"
                            value="<?= isset($_POST['title']) ? htmlspecialchars($_POST['title']) : '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Excerpt</label>
                        <textarea name="excerpt" class="form-control" rows="2" placeholder="Short summary (optional)"><?= isset($_POST['excerpt']) ? htmlspecialchars($_POST['excerpt']) : '' ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Content *</label>
                        <textarea name="content" class="form-control" rows="16" placeholder="Write article content here..."><?= isset($_POST['content']) ? htmlspecialchars($_POST['content']) : '' ?></textarea>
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
                            <option value="draft"     <?= (($_POST['status'] ?? '') === 'draft')     ? 'selected' : '' ?>>Draft</option>
                            <option value="published" <?= (($_POST['status'] ?? '') === 'published') ? 'selected' : '' ?>>Published</option>
                        </select>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn-primary-custom justify-content-center">
                            <i class="bi bi-send"></i> Publish Article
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
                        <option value="<?= $c['id'] ?>" <?= (($_POST['category_id'] ?? '') == $c['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="admin-card">
                <div class="admin-card-header"><h6>Featured Image</h6></div>
                <div class="admin-card-body">
                    <input type="file" name="image" id="imageInput" class="form-control form-control-sm" accept="image/*">
                    <img id="imagePreview" src="" alt="Preview">
                    <div style="font-size:11px;color:var(--muted);margin-top:6px">JPG, PNG, GIF or WebP. Max 5MB.</div>
                </div>
            </div>
        </div>
    </div>
</form>

<?php include 'includes/layout-end.php'; ?>
