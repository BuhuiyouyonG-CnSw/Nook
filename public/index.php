<?php
// 引入核心文件（包含初始化数据库与ip封禁等功能）
require __DIR__ . '/../core/init.php';
// 原有业务逻辑...
// 查询所有文章，按创建时间倒序（最新在前）
$stmt = $pdo->query("SELECT id, title, content, created_at FROM posts ORDER BY created_at DESC");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 引入页眉
include __DIR__ . '/header.php';
?>

<h1>我的博客</h1>

<?php if (empty($posts)): ?>
    <div class="empty-state">
        <p>暂无文章，请稍后再来。</p>
    </div>
<?php else: ?>
    <?php foreach ($posts as $post): ?>
        <article class="post-card">
            <h2>
                <a href="post.php?id=<?= $post['id'] ?>">
                    <?= htmlspecialchars($post['title']) ?>
                </a>
            </h2>
            <div class="post-meta">发布于：<?= htmlspecialchars($post['created_at']) ?></div>
            <p class="post-excerpt">
                <?= htmlspecialchars(mb_substr($post['content'], 0, 200)) ?>
                <?php if (mb_strlen($post['content']) > 200): ?>
                    ... <a href="post.php?id=<?= $post['id'] ?>" class="read-more">阅读全文</a>
                <?php endif; ?>
            </p>
        </article>
    <?php endforeach; ?>
<?php endif; ?>

<?php include __DIR__ . '/footer.php'; ?>