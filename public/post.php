<?php
//链接页眉和数据库
require __DIR__ . '/../core/init.php';
// 原有业务逻辑...
include  'header.php';

//获取id
$id =$_GET['id'] ?? 0;

//使用 prepared statement 防止sql注入
$stmt = $pdo->prepare('SELECT * FROM posts WHERE id = ?');
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post): ?>
    <div class="empty-state">
        <p>文章不存在</p>
    </div>
<?php else: ?>
    <article class="post-detail">
        <h2><?= htmlspecialchars($post['title']) ?></h2>
        <div class="post-meta">发布日期：<?= htmlspecialchars($post['created_at']) ?></div>
        <div class="post-content"><?= htmlspecialchars($post['content']) ?></div>
    </article>
<?php endif; ?>

<?php include 'footer.php';
