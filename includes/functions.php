<?php
function slugify(string $text): string {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}

function sanitize(string $input): string {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function timeAgo(string $datetime): string {
    $time = time() - strtotime($datetime);
    if ($time < 60)    return 'just now';
    if ($time < 3600)  return floor($time / 60) . ' min ago';
    if ($time < 86400) return floor($time / 3600) . ' hours ago';
    if ($time < 604800) return floor($time / 86400) . ' days ago';
    return date('M d, Y', strtotime($datetime));
}

function truncate(string $text, int $length = 120): string {
    $text = strip_tags($text);
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}

function getCategories(PDO $pdo): array {
    return $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
}

function redirect(string $url): void {
    header("Location: $url");
    exit;
}

function isAdminLoggedIn(): bool {
    return isset($_SESSION['admin_id']);
}

function requireAdmin(): void {
    if (!isAdminLoggedIn()) {
        redirect('../admin/login.php');
    }
}

function getArticleImageUrl(string $image = null): string {
    if ($image && file_exists(__DIR__ . '/../assets/uploads/' . $image)) {
        return BASE_URL . 'assets/uploads/' . $image;
    }
    return 'https://placehold.co/800x450/1a1a2e/ffffff?text=NewsPortal';
}
