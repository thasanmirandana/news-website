<?php
session_start();
require_once 'config/db.php';
require_once 'includes/functions.php';

$pageTitle = 'Home';

$hero = $pdo->query("
    SELECT a.*, c.name AS cat_name, c.slug AS cat_slug, u.full_name AS author
    FROM articles a
    LEFT JOIN categories c ON a.category_id = c.id
    LEFT JOIN users u ON a.author_id = u.id
    WHERE a.status = 'published'
    ORDER BY a.created_at DESC
    LIMIT 1
")->fetch();

$latestStmt = $pdo->query("
    SELECT a.*, c.name AS cat_name, c.slug AS cat_slug
    FROM articles a
    LEFT JOIN categories c ON a.category_id = c.id
    WHERE a.status = 'published'
    ORDER BY a.created_at DESC
    LIMIT 7
");
$latest = $latestStmt->fetchAll();

$popularStmt = $pdo->query("
    SELECT a.*, c.name AS cat_name, c.slug AS cat_slug
    FROM articles a
    LEFT JOIN categories c ON a.category_id = c.id
    WHERE a.status = 'published'
    ORDER BY a.views DESC
    LIMIT 5
");
$popular = $popularStmt->fetchAll();

$catSections = [];
$catList = getCategories($pdo);
foreach (array_slice($catList, 0, 3) as $cat) {
    $stmt = $pdo->prepare("
        SELECT a.*, c.name AS cat_name, c.slug AS cat_slug
        FROM articles a
        LEFT JOIN categories c ON a.category_id = c.id
        WHERE a.status = 'published' AND a.category_id = ?
        ORDER BY a.created_at DESC
        LIMIT 3
    ");
    $stmt->execute([$cat['id']]);
    $catSections[$cat['name']] = ['slug' => $cat['slug'], 'articles' => $stmt->fetchAll()];
}

$tickerStmt = $pdo->query("
    SELECT title, slug FROM articles WHERE status = 'published' ORDER BY created_at DESC LIMIT 6
");
$tickerArticles = $tickerStmt->fetchAll();

include 'includes/header.php';
?>

<?php if (!empty($tickerArticles)): ?>
<div class="breaking-news">
    <div class="container d-flex align-items-center">
        <span class="breaking-label">Breaking</span>
        <div class="ticker-wrap">
            <div class="ticker-content">
                <?php foreach ($tickerArticles as $t): ?>
                <a href="<?= BASE_URL ?>article.php?slug=<?= urlencode($t['slug']) ?>"><?= sanitize($t['title']) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="container my-4">
    <div class="row g-4">
        <div class="col-lg-8">

            <?php if ($hero): ?>
            <div class="hero-article">
                <img src="<?= getArticleImageUrl($hero['image']) ?>" alt="<?= sanitize($hero['title']) ?>">
                <div class="hero-overlay">
                    <a class="category-badge" href="<?= BASE_URL ?>category.php?slug=<?= urlencode($hero['cat_slug'] ?? '') ?>"><?= sanitize($hero['cat_name'] ?? 'General') ?></a>
                    <h2><a href="<?= BASE_URL ?>article.php?slug=<?= urlencode($hero['slug']) ?>"><?= sanitize($hero['title']) ?></a></h2>
                    <p class="meta">
                        <i class="bi bi-person"></i> <?= sanitize($hero['author'] ?? 'Admin') ?> &nbsp;|&nbsp;
                        <i class="bi bi-clock"></i> <?= timeAgo($hero['created_at']) ?> &nbsp;|&nbsp;
                        <i class="bi bi-eye"></i> <?= number_format($hero['views']) ?> views
                    </p>
                </div>
            </div>
            <?php endif; ?>

            <h5 class="section-heading">Latest News</h5>
            <div class="row g-3">
                <?php foreach (array_slice($latest, 1, 6) as $article): ?>
                <div class="col-md-4">
                    <div class="news-card">
                        <img src="<?= getArticleImageUrl($article['image']) ?>" alt="<?= sanitize($article['title']) ?>">
                        <div class="news-card-body">
                            <a class="category-badge" href="<?= BASE_URL ?>category.php?slug=<?= urlencode($article['cat_slug'] ?? '') ?>"><?= sanitize($article['cat_name'] ?? 'General') ?></a>
                            <h6><a href="<?= BASE_URL ?>article.php?slug=<?= urlencode($article['slug']) ?>"><?= sanitize($article['title']) ?></a></h6>
                            <div class="meta"><?= timeAgo($article['created_at']) ?></div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <?php foreach ($catSections as $catName => $data): ?>
            <?php if (!empty($data['articles'])): ?>
            <div class="mt-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="section-heading mb-0"><?= sanitize($catName) ?></h5>
                    <a href="<?= BASE_URL ?>category.php?slug=<?= urlencode($data['slug']) ?>" class="btn btn-sm btn-outline-danger">View All</a>
                </div>
                <div class="row g-3">
                    <?php foreach ($data['articles'] as $a): ?>
                    <div class="col-md-4">
                        <div class="news-card">
                            <img src="<?= getArticleImageUrl($a['image']) ?>" alt="<?= sanitize($a['title']) ?>">
                            <div class="news-card-body">
                                <h6><a href="<?= BASE_URL ?>article.php?slug=<?= urlencode($a['slug']) ?>"><?= sanitize($a['title']) ?></a></h6>
                                <div class="meta"><?= timeAgo($a['created_at']) ?></div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            <?php endforeach; ?>

        </div>

        <div class="col-lg-4">
            <div class="sidebar-card">
                <div class="sidebar-card-header">Most Popular</div>
                <div class="sidebar-card-body">
                    <?php foreach ($popular as $p): ?>
                    <div class="list-news-item">
                        <img src="<?= getArticleImageUrl($p['image']) ?>" alt="<?= sanitize($p['title']) ?>">
                        <div>
                            <h6><a href="<?= BASE_URL ?>article.php?slug=<?= urlencode($p['slug']) ?>"><?= sanitize($p['title']) ?></a></h6>
                            <div class="meta"><i class="bi bi-eye"></i> <?= number_format($p['views']) ?> views</div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="sidebar-card">
                <div class="sidebar-card-header">Categories</div>
                <div class="sidebar-card-body">
                    <ul class="category-list">
                        <?php foreach ($catList as $cat):
                            $cnt = $pdo->prepare("SELECT COUNT(*) FROM articles WHERE category_id = ? AND status='published'");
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
