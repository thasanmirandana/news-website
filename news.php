<?php
session_start();
require_once 'config/db.php';
require_once 'includes/functions.php';

$pageTitle = 'All News';

$perPage = 9;
$page    = max(1, (int)($_GET['page'] ?? 1));
$offset  = ($page - 1) * $perPage;

$total     = $pdo->query("SELECT COUNT(*) FROM articles WHERE status='published'")->fetchColumn();
$totalPages = ceil($total / $perPage);

$articles = $pdo->prepare("
    SELECT a.*, c.name AS cat_name, c.slug AS cat_slug, u.full_name AS author
    FROM articles a
    LEFT JOIN categories c ON a.category_id = c.id
    LEFT JOIN users u ON a.author_id = u.id
    WHERE a.status = 'published'
    ORDER BY a.created_at DESC
    LIMIT ? OFFSET ?
");
$articles->execute([$perPage, $offset]);
$articles = $articles->fetchAll();

$catList = getCategories($pdo);

include 'includes/header.php';
?>

<div class="container my-4">
    <div class="row g-4">
        <div class="col-lg-8">
            <h5 class="section-heading">All News</h5>
            <div class="row g-3">
                <?php foreach ($articles as $article): ?>
                <div class="col-md-4">
                    <div class="news-card h-100">
                        <img src="<?= getArticleImageUrl($article['image']) ?>" alt="<?= sanitize($article['title']) ?>">
                        <div class="news-card-body">
                            <a class="category-badge" href="<?= BASE_URL ?>category.php?slug=<?= urlencode($article['cat_slug'] ?? '') ?>"><?= sanitize($article['cat_name'] ?? 'General') ?></a>
                            <h6><a href="<?= BASE_URL ?>article.php?slug=<?= urlencode($article['slug']) ?>"><?= sanitize($article['title']) ?></a></h6>
                            <p style="font-size:12px;color:#666;margin-bottom:6px"><?= sanitize(truncate($article['excerpt'] ?? $article['content'], 90)) ?></p>
                            <div class="meta">
                                <i class="bi bi-person"></i> <?= sanitize($article['author'] ?? 'Admin') ?>
                                &nbsp;&bull;&nbsp; <?= timeAgo($article['created_at']) ?>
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
                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                    <?php endfor; ?>
                </ul>
            </nav>
            <?php endif; ?>
        </div>

        <div class="col-lg-4">
            <div class="sidebar-card">
                <div class="sidebar-card-header">Categories</div>
                <div class="sidebar-card-body">
                    <ul class="category-list">
                        <?php foreach ($catList as $cat):
                            $cnt = $pdo->prepare("SELECT COUNT(*) FROM articles WHERE category_id=? AND status='published'");
                            $cnt->execute([$cat['id']]);
                        ?>
                        <li>
                            <a href="<?= BASE_URL ?>category.php?slug=<?= urlencode($cat['slug']) ?>"><?= sanitize($cat['name']) ?></a>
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
