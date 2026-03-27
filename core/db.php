<?php
include __DIR__ .'/config.php';
// 创建PDO对象，连接数据库，设置属性等
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // 抛异常
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // 默认数组
            PDO::ATTR_EMULATE_PREPARES => false, // 真正的预处理，防注入
        ]
    );
} catch (PDOException $e) {
    die("数据库连接失败：" . $e->getMessage());
}