<?php
require __DIR__ . '/../core/init.php';
require __DIR__ . '/../core/auth.php';

// 获取所有文章，按创建时间倒序
$stmt = $pdo->query("SELECT id, title, created_at FROM posts ORDER BY created_at DESC");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/header.php';
?>

<h1>文章管理</h1>
<p><a href="new.php">写新文章</a></p>

<?php if (empty($posts)): ?>
    <p>暂无文章，快去发表第一篇吧！</p>
<?php else: ?>
    <table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse:collapse;">
        <thead>
            <tr>
                <th>ID</th>
                <th>标题</th>
                <th>发布时间</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            <?php /*foreach ($posts as $post): ?>
                <tr>
                    <td><?= $post['id'] ?></td>
                    <td>
                        <a href="post.php?id=<?= $post['id'] ?>">
                            <?= htmlspecialchars($post['title']) ?>
                        </a>
                    </td>
                    <td><?= htmlspecialchars($post['created_at']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $post['id'] ?>">编辑</a>
                        <a href="delete.php?id=<?= $post['id'] ?>" onclick="return confirm('确定要删除这篇文章吗？')">删除</a>*/
                foreach ($posts as $post) {
                        $deleteToken = generate_csrf_token('delete_post');
                ?>
                <form method="post" action="delete.php" style="display: inline;">
                    <input type="hidden" name="id" value="<?= $post['id'] ?>">
                    <input type="hidden" name="csrf_token" value="<?= $deleteToken ?>">
                    <button type="submit" onclick="return confirm('确定要删除这篇文章吗？')">删除</button>
                </form>

            <?php } ?>
        </tbody>
    </table>
<?php endif; ?>

<?php include __DIR__ . '/footer.php'; ?>