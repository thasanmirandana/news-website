<?php
session_start();
require_once 'config/db.php';
require_once 'includes/functions.php';

$slug = trim($_GET['slug'] ?? '');
if (!$slug) { redirect(BASE_URL . 'index.php'); }

$stmt = $pdo->prepare("
    SELECT a.*, c.name AS cat_name, c.slug AS cat_slug, u.full_name AS author
    FROM articles a
    LEFT JOIN categories c ON a.category_id = c.id
    LEFT JOIN users u ON a.author_id = u.id
    WHERE a.slug = ? AND a.status = 'published'
");
$stmt->execute([$slug]);
$article = $stmt->fetch();

if (!$article) { redirect(BASE_URL . 'index.php'); }

$pdo->prepare("UPDATE articles SET views = views + 1 WHERE id = ?")->execute([$article['id']]);

$related = $pdo->prepare("
    SELECT a.*, c.name AS cat_name, c.slug AS cat_slug
    FROM articles a
    LEFT JOIN categories c ON a.category_id = c.id
    WHERE a.status = 'published' AND a.category_id = ? AND a.id != ?
    ORDER BY a.created_at DESC
    LIMIT 3
");
$related->execute([$article['category_id'], $article['id']]);
$related = $related->fetchAll();

$comments = $pdo->prepare("SELECT * FROM comments WHERE article_id = ? AND status = 'approved' ORDER BY created_at ASC");
$comments->execute([$article['id']]);
$comments = $comments->fetchAll();

$commentSuccess = false;
$commentError   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_comment'])) {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $comment = trim($_POST['comment'] ?? '');

    if ($name && $email && $comment && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $ins = $pdo->prepare("INSERT INTO comments (article_id, name, email, comment, status) VALUES (?, ?, ?, ?, 'pending')");
        $ins->execute([$article['id'], $name, $email, $comment]);
        $commentSuccess = true;
    } else {
        $commentError = 'Please fill in all fields with a valid email.';
    }
}

$pageTitle = $article['title'];
$popular   = $pdo->query("
    SELECT a.*, c.name AS cat_name, c.slug AS cat_slug
    FROM articles a LEFT JOIN categories c ON a.category_id = c.id
    WHERE a.status='published' ORDER BY a.views DESC LIMIT 5
")->fetchAll();

include 'includes/header.php';
?>

<div class="container my-4">
    <div class="row g-4">
        <div class="col-lg-8">

            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb" style="font-size:13px">
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>index.php">Home</a></li>
                    <?php if ($article['cat_name']): ?>
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>category.php?slug=<?= urlencode($article['cat_slug']) ?>"><?= sanitize($article['cat_name']) ?></a></li>
                    <?php endif; ?>
                    <li class="breadcrumb-item active"><?= sanitize(truncate($article['title'], 40)) ?></li>
                </ol>
            </nav>

            <div class="article-header">
                <?php if ($article['cat_name']): ?>
                <a class="category-badge d-inline-block mb-2" href="<?= BASE_URL ?>category.php?slug=<?= urlencode($article['cat_slug']) ?>"><?= sanitize($article['cat_name']) ?></a>
                <?php endif; ?>
                <h1><?= sanitize($article['title']) ?></h1>
                <div class="article-meta">
                    <span><i class="bi bi-person-fill"></i> <?= sanitize($article['author'] ?? 'Admin') ?></span>
                    <span><i class="bi bi-calendar3"></i> <?= date('M d, Y', strtotime($article['created_at'])) ?></span>
                    <span><i class="bi bi-eye-fill"></i> <?= number_format($article['views']) ?> views</span>
                    <span><i class="bi bi-chat-fill"></i> <?= count($comments) ?> comments</span>
                </div>
            </div>

            <img class="article-featured-img" src="<?= getArticleImageUrl($article['image']) ?>" alt="<?= sanitize($article['title']) ?>">

            <div class="article-content">
                <?= $article['content'] ?>
            </div>

            <?php if (!empty($related)): ?>
            <div class="mt-5">
                <h5 class="section-heading">Related Articles</h5>
                <div class="row g-3">
                    <?php foreach ($related as $r): ?>
                    <div class="col-md-4">
                        <div class="news-card">
                            <img src="<?= getArticleImageUrl($r['image']) ?>" alt="<?= sanitize($r['title']) ?>">
                            <div class="news-card-body">
                                <h6><a href="<?= BASE_URL ?>article.php?slug=<?= urlencode($r['slug']) ?>"><?= sanitize($r['title']) ?></a></h6>
                                <div class="meta"><?= timeAgo($r['created_at']) ?></div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <div class="mt-5">
                <h5 class="section-heading">Comments (<?= count($comments) ?>)</h5>

                <?php if ($commentSuccess): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    Your comment has been submitted and is awaiting moderation.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
                <?php if ($commentError): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= sanitize($commentError) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <?php foreach ($comments as $c): ?>
                <div class="comment-item">
                    <div class="d-flex justify-content-between">
                        <span class="name"><?= sanitize($c['name']) ?></span>
                        <span class="date"><?= timeAgo($c['created_at']) ?></span>
                    </div>
                    <div class="text"><?= sanitize($c['comment']) ?></div>
                </div>
                <?php endforeach; ?>

                <?php if (empty($comments) && !$commentSuccess): ?>
                <p class="text-muted" style="font-size:14px">No comments yet. Be the first to comment!</p>
                <?php endif; ?>

                <div class="card mt-4">
                    <div class="card-header fw-bold" style="font-size:14px">Leave a Comment</div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input type="text" name="name" class="form-control form-control-sm" placeholder="Your Name *" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="email" name="email" class="form-control form-control-sm" placeholder="Your Email *" required>
                                </div>
                                <div class="col-12">
                                    <textarea name="comment" class="form-control form-control-sm" rows="4" placeholder="Write your comment..." required></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" name="submit_comment" class="btn btn-sm btn-danger">Post Comment</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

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
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
