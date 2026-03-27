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

<h2>写新文章</h2>

<?php if ($message): ?>
    <p style="color: <?= strpos($message, '成功') !== false ? 'green' : 'red' ?>">
        <?= htmlspecialchars($message) ?>
    </p>
<?php endif; ?>

<form method="post">
    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token('new_post') ?>">
    <div>
        <label>标题：</label><br>
        <input type="text" name="title" style="width: 80%;" value="<?= htmlspecialchars($title ?? '') ?>">
    </div>
    <div>
        <label>内容：</label><br>
        <textarea name="content" rows="10" style="width: 80%;"><?= htmlspecialchars($content ?? '') ?></textarea>
    </div>
    <button type="submit">发布</button>
</form>

<?php include __DIR__ . '/footer.php'; ?>