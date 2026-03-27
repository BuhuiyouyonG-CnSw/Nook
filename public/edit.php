<?php
require __DIR__ . '/../core/init.php';
require __DIR__ . '/../core/auth.php';

$id = $_GET['id'] ?? 0;
if ($id <= 0) {
    header('Location: admin.php');
    exit;
}

$stmt = $pdo->prepare("SELECT id, title, content FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();
if (!$post) {
    header('Location: admin.php');
    exit;
}

$message = '';
$title = $post['title'];
$content = $post['content'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 验证 CSRF token
    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($token, 'edit_post')) {
        die('无效的请求');
    }
    
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    if ($title === '' || $content === '') {
        $message = '标题和内容不能为空';
    } else {
        $updateStmt = $pdo->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ?");
        if ($updateStmt->execute([$title, $content, $id])) {
            header("Location: post.php?id=$id");
            exit;
        } else {
            $message = '更新失败，请重试。';
        }
    }
}

include __DIR__ . '/header.php';
?>

<h2>编辑文章</h2>

<?php if ($message): ?>
    <p style="color: red"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="post">
    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token('edit_post') ?>">
    <div>
        <label>标题：</label><br>
        <input type="text" name="title" style="width: 80%;" value="<?= htmlspecialchars($title) ?>">
    </div>
    <div>
        <label>内容：</label><br>
        <textarea name="content" rows="10" style="width: 80%;"><?= htmlspecialchars($content) ?></textarea>
    </div>
    <button type="submit">保存修改</button>
    <a href="post.php?id=<?= $id ?>">取消</a>
</form>

<?php include __DIR__ . '/footer.php'; ?>