<?php
session_start();
require_once 'config/db.php';
require_once 'includes/functions.php';

$slug = trim($_GET['slug'] ?? '');
if (!$slug) redirect(BASE_URL . 'index.php');

$cat = $pdo->prepare("SELECT * FROM categories WHERE slug = ?");
$cat->execute([$slug]);
$cat = $cat->fetch();
if (!$cat) redirect(BASE_URL . 'index.php');

$pageTitle = $cat['name'];

$perPage    = 9;
$page       = max(1, (int)($_GET['page'] ?? 1));
$offset     = ($page - 1) * $perPage;
$total      = $pdo->prepare("SELECT COUNT(*) FROM articles WHERE category_id = ? AND status='published'");
$total->execute([$cat['id']]);
$total      = $total->fetchColumn();
$totalPages = ceil($total / $perPage);

$stmt = $pdo->prepare("
    SELECT a.*, c.name AS cat_name, c.slug AS cat_slug, u.full_name AS author
    FROM articles a
    LEFT JOIN categories c ON a.category_id = c.id
    LEFT JOIN users u ON a.author_id = u.id
    WHERE a.status = 'published' AND a.category_id = ?
    ORDER BY a.created_at DESC
    LIMIT ? OFFSET ?
");
$stmt->execute([$cat['id'], $perPage, $offset]);
$articles = $stmt->fetchAll();

$catList = getCategories($pdo);
include 'includes/header.php';
?>

<div class="container my-4">
    <div class="d-flex align-items-center mb-4">
        <h5 class="section-heading mb-0 me-3"><?= sanitize($cat['name']) ?></h5>
        <span class="text-muted" style="font-size:13px"><?= $total ?> articles</span>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <?php if (empty($articles)): ?>
            <p class="text-muted">No articles in this category yet.</p>
            <?php else: ?>
            <div class="row g-3">
                <?php foreach ($articles as $a): ?>
                <div class="col-md-4">
                    <div class="news-card h-100">
                        <img src="<?= getArticleImageUrl($a['image']) ?>" alt="<?= sanitize($a['title']) ?>">
                        <div class="news-card-body">
                            <h6><a href="<?= BASE_URL ?>article.php?slug=<?= urlencode($a['slug']) ?>"><?= sanitize($a['title']) ?></a></h6>
                            <p style="font-size:12px;color:#666;margin-bottom:6px"><?= sanitize(truncate($a['excerpt'] ?? $a['content'], 80)) ?></p>
                            <div class="meta">
                                <i class="bi bi-person"></i> <?= sanitize($a['author'] ?? 'Admin') ?>
                                &nbsp;&bull;&nbsp; <?= timeAgo($a['created_at']) ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <?php if ($totalPages > 1): ?>
            <nav class="mt-4">
                <ul class="pagination justify-content-center">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                        <a class="page-link" href="?slug=<?= urlencode($slug) ?>&page=<?= $i ?>"><?= $i ?></a>
                    </li>
                    <?php endfor; ?>
                </ul>
            </nav>
            <?php endif; ?>
            <?php endif; ?>
        </div>

        <div class="col-lg-4">
            <div class="sidebar-card">
                <div class="sidebar-card-header">All Categories</div>
                <div class="sidebar-card-body">
                    <ul class="category-list">
                        <?php foreach ($catList as $c):
                            $cnt = $pdo->prepare("SELECT COUNT(*) FROM articles WHERE category_id=? AND status='published'");
                            $cnt->execute([$c['id']]);
                        ?>
                        <li>
                            <a href="<?= BASE_URL ?>category.php?slug=<?= urlencode($c['slug']) ?>" <?= $c['slug']===$slug ? 'style="color:var(--primary);font-weight:700"' : '' ?>>
                                <?= sanitize($c['name']) ?>
                            </a>
                            <span class="count"><?= $cnt->fetchColumn() ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
