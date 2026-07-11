<?php
require_once 'includes/auth.php';
require_once '../config/db.php';
require_once '../includes/functions.php';

$pageTitle = 'Dashboard';

$totalArticles   = $pdo->query("SELECT COUNT(*) FROM articles")->fetchColumn();
$publishedCount  = $pdo->query("SELECT COUNT(*) FROM articles WHERE status='published'")->fetchColumn();
$totalCategories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$totalComments   = $pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn();
$pendingComments = $pdo->query("SELECT COUNT(*) FROM comments WHERE status='pending'")->fetchColumn();
$totalContacts   = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
$unreadContacts  = $pdo->query("SELECT COUNT(*) FROM contacts WHERE is_read=0")->fetchColumn();
$totalViews      = $pdo->query("SELECT SUM(views) FROM articles")->fetchColumn() ?? 0;

$recentArticles = $pdo->query("
    SELECT a.*, c.name AS cat_name, u.full_name AS author
    FROM articles a
    LEFT JOIN categories c ON a.category_id = c.id
    LEFT JOIN users u ON a.author_id = u.id
    ORDER BY a.created_at DESC LIMIT 6
")->fetchAll();

$recentContacts = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5")->fetchAll();

include 'includes/layout.php';
?>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="icon red"><i class="bi bi-newspaper"></i></div>
            <div>
                <div class="label">Total Articles</div>
                <div class="value"><?= $totalArticles ?></div>
                <div style="font-size:11px;color:var(--muted);margin-top:2px"><?= $publishedCount ?> published</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="icon blue"><i class="bi bi-eye"></i></div>
            <div>
                <div class="label">Total Views</div>
                <div class="value"><?= number_format($totalViews) ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="icon orange"><i class="bi bi-chat-dots"></i></div>
            <div>
                <div class="label">Comments</div>
                <div class="value"><?= $totalComments ?></div>
                <div style="font-size:11px;color:var(--muted);margin-top:2px"><?= $pendingComments ?> pending</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="icon green"><i class="bi bi-envelope"></i></div>
            <div>
                <div class="label">Messages</div>
                <div class="value"><?= $totalContacts ?></div>
                <div style="font-size:11px;color:var(--muted);margin-top:2px"><?= $unreadContacts ?> unread</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <h6>Recent Articles</h6>
                <a href="<?= BASE_URL ?>admin/add-article.php" class="btn-primary-custom" style="padding:5px 14px;font-size:12px">
                    <i class="bi bi-plus"></i> Add New
                </a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Views</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentArticles as $a): ?>
                        <tr>
                            <td>
                                <div style="font-weight:500;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                                    <?= htmlspecialchars($a['title']) ?>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($a['cat_name'] ?? '—') ?></td>
                            <td><span class="badge-status badge-<?= $a['status'] ?>"><?= ucfirst($a['status']) ?></span></td>
                            <td><?= number_format($a['views']) ?></td>
                            <td style="white-space:nowrap"><?= date('M d, Y', strtotime($a['created_at'])) ?></td>
                            <td style="white-space:nowrap">
                                <a href="<?= BASE_URL ?>admin/edit-article.php?id=<?= $a['id'] ?>" class="btn-sm-action btn-edit"><i class="bi bi-pencil"></i></a>
                                <a href="<?= BASE_URL ?>article.php?slug=<?= urlencode($a['slug']) ?>" target="_blank" class="btn-sm-action btn-view ms-1"><i class="bi bi-eye"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="admin-card">
            <div class="admin-card-header">
                <h6>Recent Messages</h6>
                <a href="<?= BASE_URL ?>admin/contacts.php" style="font-size:12px;color:var(--primary)">View All</a>
            </div>
            <?php foreach ($recentContacts as $c): ?>
            <div style="padding:12px 16px;border-bottom:1px solid var(--border)">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div style="font-weight:500;font-size:13px"><?= htmlspecialchars($c['name']) ?></div>
                        <div style="font-size:12px;color:var(--muted)"><?= htmlspecialchars(truncate($c['subject'], 40)) ?></div>
                    </div>
                    <?php if (!$c['is_read']): ?>
                    <span class="badge-status badge-unread" style="font-size:10px">New</span>
                    <?php endif; ?>
                </div>
                <div style="font-size:11px;color:#aaa;margin-top:2px"><?= timeAgo($c['created_at']) ?></div>
            </div>
            <?php endforeach; ?>
            <?php if (empty($recentContacts)): ?>
            <div style="padding:20px;text-align:center;color:var(--muted);font-size:13px">No messages yet.</div>
            <?php endif; ?>
        </div>

        <div class="admin-card mt-3">
            <div class="admin-card-header"><h6>Quick Actions</h6></div>
            <div class="admin-card-body" style="display:flex;flex-direction:column;gap:8px">
                <a href="<?= BASE_URL ?>admin/add-article.php" class="btn-primary-custom justify-content-center">
                    <i class="bi bi-plus-circle"></i> New Article
                </a>
                <a href="<?= BASE_URL ?>admin/categories.php" class="btn-sm-action btn-edit" style="padding:8px 14px;justify-content:center">
                    <i class="bi bi-tag"></i> Manage Categories
                </a>
                <a href="<?= BASE_URL ?>admin/comments.php" class="btn-sm-action btn-view" style="padding:8px 14px;justify-content:center">
                    <i class="bi bi-chat-dots"></i> Moderate Comments
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/layout-end.php'; ?>
