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

if (!$post) {
    echo '<p>文章不存在</p>';
}else{
    echo '<h2>' . htmlspecialchars($post['title']) . '</h2>';
    echo '<p>' . htmlspecialchars($post['content']) . '</p>';
    echo '<small>发布日期：' .$post['created_at'] . '</small>';
}

//页脚
include 'footer.php';
