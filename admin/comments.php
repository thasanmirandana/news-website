<?php
require_once 'includes/auth.php';
require_once '../config/db.php';
require_once '../includes/functions.php';

$pageTitle = 'Manage Comments';

if (isset($_GET['approve']) && (int)$_GET['approve']) {
    $pdo->prepare("UPDATE comments SET status='approved' WHERE id=?")->execute([(int)$_GET['approve']]);
    $_SESSION['success'] = 'Comment approved.';
    header('Location: comments.php');
    exit;
}

if (isset($_GET['reject']) && (int)$_GET['reject']) {
    $pdo->prepare("UPDATE comments SET status='rejected' WHERE id=?")->execute([(int)$_GET['reject']]);
    $_SESSION['success'] = 'Comment rejected.';
    header('Location: comments.php');
    exit;
}

if (isset($_GET['delete']) && (int)$_GET['delete']) {
    $pdo->prepare("DELETE FROM comments WHERE id=?")->execute([(int)$_GET['delete']]);
    $_SESSION['success'] = 'Comment deleted.';
    header('Location: comments.php');
    exit;
}

$filter = trim($_GET['filter'] ?? 'all');
$where  = $filter !== 'all' ? "WHERE c.status = '$filter'" : '';

$comments = $pdo->query("
    SELECT c.*, a.title AS article_title, a.slug AS article_slug
    FROM comments c
    LEFT JOIN articles a ON c.article_id = a.id
    $where
    ORDER BY c.created_at DESC
")->fetchAll();

$counts = $pdo->query("
    SELECT status, COUNT(*) AS cnt FROM comments GROUP BY status
")->fetchAll(PDO::FETCH_KEY_PAIR);

$success = $_SESSION['success'] ?? '';
unset($_SESSION['success']);

include 'includes/layout.php';
?>

<?php if ($success): ?>
<div class="alert alert-success alert-dismissible fade show mb-3"><?= htmlspecialchars($success) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-header">
        <h6>Comments</h6>
        <div class="d-flex gap-1">
            <?php
            $tabs = ['all' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'];
            foreach ($tabs as $key => $label):
            ?>
            <a href="?filter=<?= $key ?>" class="btn btn-sm <?= $filter === $key ? 'btn-secondary' : 'btn-outline-secondary' ?>">
                <?= $label ?>
                <?php if ($key !== 'all' && isset($counts[$key])): ?>
                <span style="margin-left:3px;opacity:.8">(<?= $counts[$key] ?>)</span>
                <?php endif; ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Author</th>
                    <th>Comment</th>
                    <th>Article</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($comments)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">No comments found.</td></tr>
                <?php endif; ?>
                <?php foreach ($comments as $i => $c): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td>
                        <div style="font-weight:500;font-size:13px"><?= htmlspecialchars($c['name']) ?></div>
                        <div style="font-size:11px;color:var(--muted)"><?= htmlspecialchars($c['email']) ?></div>
                    </td>
                    <td style="max-width:220px">
                        <div style="font-size:13px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                            <?= htmlspecialchars(truncate($c['comment'], 80)) ?>
                        </div>
                    </td>
                    <td style="max-width:180px">
                        <a href="<?= BASE_URL ?>article.php?slug=<?= urlencode($c['article_slug'] ?? '') ?>" target="_blank"
                            style="font-size:12px;color:var(--primary)">
                            <?= htmlspecialchars(truncate($c['article_title'] ?? 'Unknown', 35)) ?>
                        </a>
                    </td>
                    <td><span class="badge-status badge-<?= $c['status'] ?>"><?= ucfirst($c['status']) ?></span></td>
                    <td style="white-space:nowrap;font-size:12px"><?= date('M d, Y', strtotime($c['created_at'])) ?></td>
                    <td style="white-space:nowrap">
                        <?php if ($c['status'] !== 'approved'): ?>
                        <a href="?approve=<?= $c['id'] ?>" class="btn-sm-action btn-view"><i class="bi bi-check2"></i> Approve</a>
                        <?php endif; ?>
                        <?php if ($c['status'] !== 'rejected'): ?>
                        <a href="?reject=<?= $c['id'] ?>" class="btn-sm-action btn-edit ms-1"><i class="bi bi-x"></i> Reject</a>
                        <?php endif; ?>
                        <a href="?delete=<?= $c['id'] ?>" class="btn-sm-action btn-delete ms-1"
                            onclick="return confirm('Delete this comment permanently?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/layout-end.php'; ?>
