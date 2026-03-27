<?php
require __DIR__ . '/../core/init.php';
require __DIR__ . '/../core/auth.php';

$id = $_POST['id'] ?? 0;
$token = $_POST['csrf_token'] ?? '';

if (!verify_csrf_token($token, 'delete_post')) {
    die('无效的请求');
}

if ($id <= 0) {
    header('Location: admin.php');
    exit;
}

$stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
$stmt->execute([$id]);

header('Location: admin.php');
exit;