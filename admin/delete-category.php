<?php
require_once 'includes/auth.php';
require_once '../config/db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $pdo->prepare("DELETE FROM categories WHERE id = ?")->execute([$id]);
    $_SESSION['success'] = 'Category deleted. Associated articles have been uncategorized.';
}

header('Location: categories.php');
exit;
