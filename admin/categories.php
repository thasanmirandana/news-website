<?php
require_once 'includes/auth.php';
require_once '../config/db.php';
require_once '../includes/functions.php';

$pageTitle = 'Manage Categories';

$cats = $pdo->query("
    SELECT c.*, COUNT(a.id) AS article_count
    FROM categories c
    LEFT JOIN articles a ON a.category_id = c.id
    GROUP BY c.id
    ORDER BY c.name ASC
")->fetchAll();

$success = $_SESSION['success'] ?? '';
$error   = $_SESSION['error']   ?? '';
unset($_SESSION['success'], $_SESSION['error']);

include 'includes/layout.php';
?>

<?php if ($success): ?>
<div class="alert alert-success alert-dismissible fade show mb-3"><?= htmlspecialchars($success) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<?php if ($error): ?>
<div class="alert alert-danger alert-dismissible fade show mb-3"><?= htmlspecialchars($error) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="admin-card">
            <div class="admin-card-header"><h6>Add New Category</h6></div>
            <div class="admin-card-body">
                <form method="POST" action="add-category.php">
                    <div class="mb-3">
                        <label class="form-label">Category Name *</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Technology" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Brief description..."></textarea>
                    </div>
                    <button type="submit" class="btn-primary-custom">
                        <i class="bi bi-plus-circle"></i> Add Category
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header"><h6>All Categories (<?= count($cats) ?>)</h6></div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Articles</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($cats)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">No categories found.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($cats as $i => $c): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><strong><?= htmlspecialchars($c['name']) ?></strong></td>
                            <td><code style="font-size:12px"><?= htmlspecialchars($c['slug']) ?></code></td>
                            <td><?= $c['article_count'] ?></td>
                            <td><?= date('M d, Y', strtotime($c['created_at'])) ?></td>
                            <td style="white-space:nowrap">
                                <a href="edit-category.php?id=<?= $c['id'] ?>" class="btn-sm-action btn-edit"><i class="bi bi-pencil"></i> Edit</a>
                                <a href="delete-category.php?id=<?= $c['id'] ?>" class="btn-sm-action btn-delete ms-1"
                                    onclick="return confirm('Delete category \'<?= htmlspecialchars(addslashes($c['name'])) ?>\'? Articles in this category will be uncategorized.')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/layout-end.php'; ?>
