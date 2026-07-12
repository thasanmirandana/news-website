<?php
require_once 'includes/auth.php';
require_once '../config/db.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name']        ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($name) {
        $slug = slugify($name);
        $dup  = $pdo->prepare("SELECT id FROM categories WHERE slug = ?");
        $dup->execute([$slug]);
        if ($dup->fetch()) {
            $slug .= '-' . time();
        }
        $stmt = $pdo->prepare("INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)");
        $stmt->execute([$name, $slug, $description ?: null]);
        $_SESSION['success'] = "Category '$name' added successfully.";
    } else {
        $_SESSION['error'] = 'Category name is required.';
    }
}

header('Location: categories.php');
exit;
