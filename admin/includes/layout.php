<?php
$currentPage = basename($_SERVER['PHP_SELF']);
function isActive(string $file): string {
    global $currentPage;
    return $currentPage === $file ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | ' : '' ?>Admin - NewsPortal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>admin/assets/css/admin.css" rel="stylesheet">
</head>
<body>

<aside class="sidebar">
    <a href="<?= BASE_URL ?>index.php" class="sidebar-brand" target="_blank">
        <div class="logo">News<span>Portal</span></div>
        <div class="subtitle">Admin Panel</div>
    </a>

    <nav class="sidebar-nav">
        <div class="nav-section">Main</div>
        <a href="<?= BASE_URL ?>admin/index.php" class="<?= isActive('index.php') ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="nav-section">Content</div>
        <a href="<?= BASE_URL ?>admin/articles.php" class="<?= isActive('articles.php') ?>">
            <i class="bi bi-newspaper"></i> Articles
        </a>
        <a href="<?= BASE_URL ?>admin/add-article.php" class="<?= isActive('add-article.php') ?>">
            <i class="bi bi-plus-circle"></i> Add Article
        </a>
        <a href="<?= BASE_URL ?>admin/categories.php" class="<?= isActive('categories.php') ?>">
            <i class="bi bi-tag"></i> Categories
        </a>

        <div class="nav-section">Engagement</div>
        <a href="<?= BASE_URL ?>admin/comments.php" class="<?= isActive('comments.php') ?>">
            <i class="bi bi-chat-dots"></i> Comments
        </a>
        <a href="<?= BASE_URL ?>admin/contacts.php" class="<?= isActive('contacts.php') ?>">
            <i class="bi bi-envelope"></i> Contact Messages
        </a>

        <div class="nav-section">Account</div>
        <a href="<?= BASE_URL ?>admin/logout.php">
            <i class="bi bi-box-arrow-left"></i> Logout
        </a>
    </nav>

    <div class="sidebar-footer">
        Logged in as <strong style="color:#fff"><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></strong>
    </div>
</aside>

<div class="main-content">
    <div class="topbar">
        <span class="page-title"><?= isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Dashboard' ?></span>
        <div class="admin-info">
            <i class="bi bi-person-circle me-1"></i>
            <strong><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></strong>
            &nbsp;|&nbsp;
            <a href="<?= BASE_URL ?>admin/logout.php" style="color:var(--primary);text-decoration:none">Logout</a>
        </div>
    </div>
    <div class="page-content">
