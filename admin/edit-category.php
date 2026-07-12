<?php
require_once 'includes/auth.php';
require_once '../config/db.php';
require_once '../includes/functions.php';

$pageTitle = 'Edit Category';
$id        = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: categories.php'); exit; }

$cat = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$cat->execute([$id]);
$cat = $cat->fetch();
if (!$cat) { header('Location: categories.php'); exit; }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name']        ?? '');
    $description = trim($_POST['description'] ?? '');

    if (empty($name)) {
        $errors[] = 'Category name is required.';
    } else {
        $slug = slugify($name);
        $dup  = $pdo->prepare("SELECT id FROM categories WHERE slug = ? AND id != ?");
        $dup->execute([$slug, $id]);
        if ($dup->fetch()) $slug .= '-' . time();

        $stmt = $pdo->prepare("UPDATE categories SET name=?, slug=?, description=? WHERE id=?");
        $stmt->execute([$name, $slug, $description ?: null, $id]);
        $_SESSION['success'] = 'Category updated successfully.';
        header('Location: categories.php');
        exit;
    }
}

include 'includes/layout.php';
?>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger alert-dismissible fade show mb-3">
    <?= htmlspecialchars($errors[0]) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="admin-card">
            <div class="admin-card-header"><h6>Edit Category</h6></div>
            <div class="admin-card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Category Name *</label>
                        <input type="text" name="name" class="form-control"
                            value="<?= htmlspecialchars($_POST['name'] ?? $cat['name']) ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($_POST['description'] ?? $cat['description'] ?? '') ?></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-primary-custom">
                            <i class="bi bi-check2"></i> Save Changes
                        </button>
                        <a href="categories.php" class="btn btn-outline-secondary btn-sm">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/layout-end.php'; ?>
