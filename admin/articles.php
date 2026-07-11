<?php
require_once 'includes/auth.php';
require_once '../config/db.php';
require_once '../includes/functions.php';

$pageTitle = 'Manage Articles';

$perPage    = 10;
$page       = max(1, (int)($_GET['page'] ?? 1));
$offset     = ($page - 1) * $perPage;
$search     = trim($_GET['search'] ?? '');
$filterCat  = (int)($_GET['cat'] ?? 0);
$filterStat = trim($_GET['status'] ?? '');

$where  = ['1=1'];
$params = [];

if ($search) {
    $where[]  = '(a.title LIKE ? OR a.excerpt LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($filterCat) {
    $where[]  = 'a.category_id = ?';
    $params[] = $filterCat;
}
if ($filterStat) {
    $where[]  = 'a.status = ?';
    $params[] = $filterStat;
}

$whereSql = implode(' AND ', $where);

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM articles a WHERE $whereSql");
$countStmt->execute($params);
$total      = $countStmt->fetchColumn();
$totalPages = ceil($total / $perPage);

$stmt = $pdo->prepare("
    SELECT a.*, c.name AS cat_name, u.full_name AS author
    FROM articles a
    LEFT JOIN categories c ON a.category_id = c.id
    LEFT JOIN users u ON a.author_id = u.id
    WHERE $whereSql
    ORDER BY a.created_at DESC
    LIMIT ? OFFSET ?
");
$stmt->execute(array_merge($params, [$perPage, $offset]));
$articles = $stmt->fetchAll();

$cats = getCategories($pdo);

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

<div class="admin-card">
    <div class="admin-card-header">
        <h6>All Articles (<?= $total ?>)</h6>
        <a href="<?= BASE_URL ?>admin/add-article.php" class="btn-primary-custom" style="padding:6px 14px;font-size:12px">
            <i class="bi bi-plus"></i> Add Article
        </a>
    </div>
    <div class="admin-card-body" style="padding:14px 16px">
        <form method="GET" class="d-flex gap-2 flex-wrap">
            <input type="text" name="search" class="form-control form-control-sm" style="width:200px" placeholder="Search..." value="<?= htmlspecialchars($search) ?>">
            <select name="cat" class="form-select form-select-sm" style="width:160px">
                <option value="">All Categories</option>
                <?php foreach ($cats as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $filterCat == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="status" class="form-select form-select-sm" style="width:140px">
                <option value="">All Status</option>
                <option value="published" <?= $filterStat === 'published' ? 'selected' : '' ?>>Published</option>
                <option value="draft"     <?= $filterStat === 'draft'     ? 'selected' : '' ?>>Draft</option>
            </select>
            <button type="submit" class="btn btn-sm btn-secondary">Filter</button>
            <a href="articles.php" class="btn btn-sm btn-outline-secondary">Reset</a>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th style="width:50px">#</th>
                    <th style="width:60px">Image</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Author</th>
                    <th>Status</th>
                    <th>Views</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($articles)): ?>
                <tr><td colspan="9" class="text-center text-muted py-4">No articles found.</td></tr>
                <?php endif; ?>
                <?php foreach ($articles as $i => $a): ?>
                <tr>
                    <td><?= $offset + $i + 1 ?></td>
                    <td><img src="<?= getArticleImageUrl($a['image']) ?>" class="article-thumb" alt=""></td>
                    <td>
                        <div style="font-weight:500;max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                            <?= htmlspecialchars($a['title']) ?>
                        </div>
                    </td>
                    <td><?= htmlspecialchars($a['cat_name'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($a['author'] ?? '—') ?></td>
                    <td><span class="badge-status badge-<?= $a['status'] ?>"><?= ucfirst($a['status']) ?></span></td>
                    <td><?= number_format($a['views']) ?></td>
                    <td style="white-space:nowrap"><?= date('M d, Y', strtotime($a['created_at'])) ?></td>
                    <td style="white-space:nowrap">
                        <a href="edit-article.php?id=<?= $a['id'] ?>" class="btn-sm-action btn-edit"><i class="bi bi-pencil"></i> Edit</a>
                        <a href="<?= BASE_URL ?>article.php?slug=<?= urlencode($a['slug']) ?>" target="_blank" class="btn-sm-action btn-view ms-1"><i class="bi bi-eye"></i></a>
                        <a href="delete-article.php?id=<?= $a['id'] ?>" class="btn-sm-action btn-delete ms-1"
                            onclick="return confirm('Delete this article? This cannot be undone.')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
    <div class="admin-card-body" style="padding:12px 16px">
        <nav>
            <ul class="pagination pagination-sm mb-0">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&cat=<?= $filterCat ?>&status=<?= urlencode($filterStat) ?>"><?= $i ?></a>
                </li>
                <?php endfor; ?>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/layout-end.php'; ?>
