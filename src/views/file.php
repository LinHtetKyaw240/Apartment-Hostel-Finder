<?php
require_once __DIR__ . '/../../config/init.php';

if (!is_logged_in()) {
    redirect('src/auth/login.php');
}

$type = $_GET['type'] ?? '';
$id = get_int('id');
$path = '';
if ($type === 'proof') {
    $row = db_one($dbcon, "SELECT owner_id, proof_file AS file FROM accommodations WHERE accommodation_id = ?", "i", [$id]);
} elseif ($type === 'payment') {
    $row = db_one($dbcon, "SELECT owner_id, payment_screenshot AS file FROM subscriptions WHERE subscription_id = ?", "i", [$id]);
} else {
    $row = null;
}
$allowed = $row && (user_role() === 'admin' || (user_role() === 'owner' && $row['owner_id'] == user_id()));
if ($allowed && $row['file']) {
    $path = ROOT . '/' . $row['file'];
}
if (!$path || !is_file($path) || !str_starts_with(realpath($path), realpath(ROOT . '/uploads'))) {
    http_response_code(404);
    die('File not found.');
}

header('Content-Type: ' . mime_content_type($path));
header('Content-Length: ' . filesize($path));
header('Content-Disposition: inline; filename="' . basename($path) . '"');
header('X-Content-Type-Options: nosniff');
readfile($path);
