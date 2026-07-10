<?php
session_start();
require_once 'config/db.php';
require_once 'includes/functions.php';

$q       = trim($_GET['q'] ?? '');
$results = [];

if ($q) {
    $like = '%' . $q . '%';
    $stmt = $pdo->prepare("
        SELECT a.*, c.name AS cat_name, c.slug AS cat_slug, u.full_name AS author
        FROM articles a
        LEFT JOIN categories c ON a.category_id = c.id
        LEFT JOIN users u ON a.author_id = u.id
        WHERE a.status = 'published' AND (a.title LIKE ? OR a.content LIKE ? OR a.excerpt LIKE ?)
        ORDER BY a.created_at DESC
        LIMIT 20
    ");
    $stmt->execute([$like, $like, $like]);
    $results = $stmt->fetchAll();
}

$pageTitle = $q ? 'Search: ' . $q : 'Search';
include 'includes/header.php';
?>

<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <form method="GET" class="mb-4">
                <div class="input-group">
                    <input type="search" name="q" class="form-control" placeholder="Search for news..."
                        value="<?= sanitize($q) ?>">
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-search"></i> Search
                    </button>
                </div>
            </form>

            <?php if ($q): ?>
            <h5 class="section-heading">
                <?= count($results) ?> result<?= count($results) !== 1 ? 's' : '' ?> for "<?= sanitize($q) ?>"
            </h5>

            <?php if (empty($results)): ?>
            <div class="text-center py-5">
                <i class="bi bi-search" style="font-size:3rem;color:#ccc"></i>
                <p class="mt-3 text-muted">No articles found for your search. Try different keywords.</p>
            </div>
            <?php else: ?>
            <?php foreach ($results as $r): ?>
            <div class="search-result-item">
                <div class="d-flex gap-3">
                    <img src="<?= getArticleImageUrl($r['image']) ?>" alt="<?= sanitize($r['title']) ?>"
                        style="width:120px;height:80px;object-fit:cover;border-radius:4px;flex-shrink:0">
                    <div>
                        <a class="category-badge" href="<?= BASE_URL ?>category.php?slug=<?= urlencode($r['cat_slug'] ?? '') ?>"><?= sanitize($r['cat_name'] ?? 'General') ?></a>
                        <h5 class="mt-1 mb-1" style="font-size:15px">
                            <a href="<?= BASE_URL ?>article.php?slug=<?= urlencode($r['slug']) ?>"><?= sanitize($r['title']) ?></a>
                        </h5>
                        <p style="font-size:13px;color:#666;margin-bottom:4px"><?= sanitize(truncate($r['excerpt'] ?? $r['content'], 120)) ?></p>
                        <span style="font-size:12px;color:#999">
                            <i class="bi bi-person"></i> <?= sanitize($r['author'] ?? 'Admin') ?>
                            &nbsp;&bull;&nbsp; <?= timeAgo($r['created_at']) ?>
                        </span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
