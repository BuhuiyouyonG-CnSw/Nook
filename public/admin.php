<?php
require __DIR__ . '/../core/init.php';
// 原有业务逻辑...
require __DIR__ . '/../core/auth.php';

// 获取所有文章，按创建时间倒序
$stmt = $pdo->query("SELECT id, title, created_at FROM posts ORDER BY created_at DESC");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/header.php';
?>

<h1>文章管理</h1>
<p><a href="new.php" class="btn">写新文章</a></p>

<?php if (empty($posts)): ?>
    <div class="empty-state">
        <p>暂无文章，快去发表第一篇吧！</p>
    </div>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>标题</th>
                <th>发布时间</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($posts as $post): ?>
                <tr>
                    <td><?= $post['id'] ?></td>
                    <td><a href="post.php?id=<?= $post['id'] ?>"><?= htmlspecialchars($post['title']) ?></a></td>
                    <td><?= htmlspecialchars($post['created_at']) ?></td>
                    <td>
                        <form method="post" action="delete.php" style="display: inline;">
                            <input type="hidden" name="id" value="<?= $post['id'] ?>">
                            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token('delete_post') ?>">
                            <button type="submit" class="btn btn-secondary" onclick="return confirm('确定要删除这篇文章吗？')">删除</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php include __DIR__ . '/footer.php'; ?>