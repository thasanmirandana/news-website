<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? sanitize($pageTitle) . ' | ' : '' ?><?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>assets/css/style.css" rel="stylesheet">
</head>
<body>

<div class="topbar">
    <div class="container d-flex justify-content-between align-items-center">
        <span><?= date('l, F j, Y') ?></span>
        <div>
            <a href="<?= BASE_URL ?>index.php" class="me-3">Home</a>
            <a href="<?= BASE_URL ?>about.php" class="me-3">About</a>
            <a href="<?= BASE_URL ?>contact.php">Contact</a>
        </div>
    </div>
</div>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="<?= BASE_URL ?>index.php">
            News<span>Portal</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'news.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>news.php">All News</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Categories</a>
                    <ul class="dropdown-menu">
                        <?php
                        $navCats = getCategories($pdo);
                        foreach ($navCats as $nc):
                        ?>
                        <li>
                            <a class="dropdown-item" href="<?= BASE_URL ?>category.php?slug=<?= urlencode($nc['slug']) ?>">
                                <?= sanitize($nc['name']) ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'about.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'contact.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>contact.php">Contact</a>
                </li>
            </ul>
            <form class="d-flex" action="<?= BASE_URL ?>search.php" method="GET">
                <input class="form-control me-0" type="search" name="q" placeholder="Search news..."
                    value="<?= isset($_GET['q']) ? sanitize($_GET['q']) : '' ?>" style="min-width:180px">
                <button class="btn-search" type="submit"><i class="bi bi-search"></i></button>
            </form>
        </div>
    </div>
</nav>
