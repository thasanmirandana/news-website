<?php
require_once 'includes/auth.php';
require_once '../config/db.php';
require_once '../includes/functions.php';

$pageTitle = 'Contact Messages';

if (isset($_GET['mark_read']) && (int)$_GET['mark_read']) {
    $pdo->prepare("UPDATE contacts SET is_read = 1 WHERE id = ?")->execute([(int)$_GET['mark_read']]);
    header('Location: contacts.php');
    exit;
}

if (isset($_GET['delete']) && (int)$_GET['delete']) {
    $pdo->prepare("DELETE FROM contacts WHERE id = ?")->execute([(int)$_GET['delete']]);
    $_SESSION['success'] = 'Message deleted.';
    header('Location: contacts.php');
    exit;
}

if (isset($_GET['mark_all_read'])) {
    $pdo->exec("UPDATE contacts SET is_read = 1");
    header('Location: contacts.php');
    exit;
}

$filter  = trim($_GET['filter'] ?? '');
$where   = $filter === 'unread' ? 'WHERE is_read = 0' : '';
$contacts = $pdo->query("SELECT * FROM contacts $where ORDER BY created_at DESC")->fetchAll();
$unreadCount = $pdo->query("SELECT COUNT(*) FROM contacts WHERE is_read = 0")->fetchColumn();

$success = $_SESSION['success'] ?? '';
unset($_SESSION['success']);

include 'includes/layout.php';
?>

<?php if ($success): ?>
<div class="alert alert-success alert-dismissible fade show mb-3"><?= htmlspecialchars($success) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-header">
        <h6>Messages (<?= count($contacts) ?>  <?= $unreadCount ? "<span class='badge-status badge-unread ms-1'>$unreadCount unread</span>" : '' ?>)</h6>
        <div class="d-flex gap-2">
            <a href="?filter=unread" class="btn btn-sm <?= $filter === 'unread' ? 'btn-secondary' : 'btn-outline-secondary' ?>">Unread Only</a>
            <a href="contacts.php" class="btn btn-sm btn-outline-secondary">All</a>
            <?php if ($unreadCount): ?>
            <a href="?mark_all_read=1" class="btn btn-sm btn-outline-success" onclick="return confirm('Mark all as read?')">Mark All Read</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($contacts)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">No messages found.</td></tr>
                <?php endif; ?>
                <?php foreach ($contacts as $i => $c): ?>
                <tr <?= !$c['is_read'] ? 'style="background:#f0f4ff"' : '' ?>>
                    <td><?= $i + 1 ?></td>
                    <td style="font-weight:<?= !$c['is_read'] ? '600' : '400' ?>"><?= htmlspecialchars($c['name']) ?></td>
                    <td style="font-size:12px"><?= htmlspecialchars($c['email']) ?></td>
                    <td><?= htmlspecialchars(truncate($c['subject'], 40)) ?></td>
                    <td>
                        <span class="badge-status <?= $c['is_read'] ? 'badge-read' : 'badge-unread' ?>">
                            <?= $c['is_read'] ? 'Read' : 'New' ?>
                        </span>
                    </td>
                    <td style="white-space:nowrap"><?= date('M d, Y H:i', strtotime($c['created_at'])) ?></td>
                    <td style="white-space:nowrap">
                        <button type="button" class="btn-sm-action btn-view"
                            data-bs-toggle="modal" data-bs-target="#msgModal"
                            data-name="<?= htmlspecialchars($c['name']) ?>"
                            data-email="<?= htmlspecialchars($c['email']) ?>"
                            data-subject="<?= htmlspecialchars($c['subject']) ?>"
                            data-message="<?= htmlspecialchars($c['message']) ?>"
                            data-date="<?= date('M d, Y H:i', strtotime($c['created_at'])) ?>"
                            data-id="<?= $c['id'] ?>">
                            <i class="bi bi-eye"></i> View
                        </button>
                        <a href="?delete=<?= $c['id'] ?>" class="btn-sm-action btn-delete ms-1"
                            onclick="return confirm('Delete this message?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="msgModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background:var(--sidebar-bg);color:#fff">
                <h6 class="modal-title mb-0">Message Detail</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-sm" style="font-size:13px">
                    <tr><td style="width:80px;color:var(--muted)">From</td><td id="mName" style="font-weight:600"></td></tr>
                    <tr><td style="color:var(--muted)">Email</td><td><a id="mEmail" href="#"></a></td></tr>
                    <tr><td style="color:var(--muted)">Subject</td><td id="mSubject"></td></tr>
                    <tr><td style="color:var(--muted)">Date</td><td id="mDate"></td></tr>
                </table>
                <hr>
                <div id="mMessage" style="font-size:14px;line-height:1.8;white-space:pre-wrap"></div>
            </div>
            <div class="modal-footer">
                <a id="mMarkRead" href="#" class="btn btn-sm btn-success">Mark as Read</a>
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('msgModal').addEventListener('show.bs.modal', function(e) {
    var btn = e.relatedTarget;
    document.getElementById('mName').textContent    = btn.dataset.name;
    document.getElementById('mEmail').textContent   = btn.dataset.email;
    document.getElementById('mEmail').href          = 'mailto:' + btn.dataset.email;
    document.getElementById('mSubject').textContent = btn.dataset.subject;
    document.getElementById('mDate').textContent    = btn.dataset.date;
    document.getElementById('mMessage').textContent = btn.dataset.message;
    document.getElementById('mMarkRead').href       = 'contacts.php?mark_read=' + btn.dataset.id;
});
</script>

<?php include 'includes/layout-end.php'; ?>
