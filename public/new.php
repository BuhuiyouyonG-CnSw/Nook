<?php
require __DIR__ . '/../core/init.php';
require __DIR__ . '/../core/auth.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 验证 CSRF token
    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($token, 'new_post')) {
        die('无效的请求');
    }

    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    if ($title === '' || $content === '') {
        $message = '标题和内容不能为空';
    } else {
        $stmt = $pdo->prepare("INSERT INTO posts (title, content, created_at) VALUES (?, ?, NOW())");
        if ($stmt->execute([$title, $content])) {
            $message = '文章发布成功！';
            $title = $content = '';
        } else {
            $message = '发布失败，请重试。';
        }
    }
}

include __DIR__ . '/header.php';
?>

<h1>写新文章</h1>

<?php if ($message): ?>
    <p style="color: <?= strpos($message, '成功') !== false ? 'green' : 'red' ?>; margin-bottom: 20px;">
        <?= htmlspecialchars($message) ?>
    </p>
<?php endif; ?>

<form method="post">
    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token('new_post') ?>">
    <div class="form-group">
        <label for="title">标题</label>
        <input type="text" name="title" id="title" value="<?= htmlspecialchars($title ?? '') ?>" required>
    </div>
    <div class="form-group">
        <label for="content">内容</label>
        <textarea name="content" id="content" rows="12" required><?= htmlspecialchars($content ?? '') ?></textarea>
    </div>
    <button type="submit" class="btn">发布文章</button>
</form>

<?php include __DIR__ . '/footer.php'; ?>