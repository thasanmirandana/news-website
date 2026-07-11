<?php
require_once 'includes/auth.php';
require_once '../config/db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $art = $pdo->prepare("SELECT image FROM articles WHERE id = ?");
    $art->execute([$id]);
    $art = $art->fetch();

    if ($art) {
        if ($art['image']) {
            $path = __DIR__ . '/../assets/uploads/' . $art['image'];
            if (file_exists($path)) unlink($path);
        }
        $pdo->prepare("DELETE FROM articles WHERE id = ?")->execute([$id]);
        $_SESSION['success'] = 'Article deleted successfully.';
    }
}

header('Location: articles.php');
exit;
