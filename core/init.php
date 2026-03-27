<?php
/**
 * 全局初始化文件
 * 所有页面必须首先包含此文件
 * 功能：
 * - 设置错误报告（开发环境可调试，生产环境应关闭显示）
 * - 启动 session（安全设置由 session.php 负责）
 * - 建立数据库连接
 * - 检查 IP 是否被封禁，若被封禁则返回 404
 */

// 错误报告（生产环境关闭显示）
error_reporting(0);
ini_set('display_errors', 0);

// 引入核心组件
require __DIR__ . '/session.php';   // 启动 session，设置安全 cookie
require __DIR__ . '/db.php';        // 创建 $pdo 对象
require __DIR__ . '/ip_ban.php';    // IP 封禁相关函数
require __DIR__ . '/csrf.php';      // CSRF 防护相关函数


// 检查 IP 是否被封禁（is_banned = 1）
if (is_ip_banned()) {
    http_response_code(404);
    // 加载自定义 404 页面（静态 HTML 文件，避免递归）
    $notFoundFile = __DIR__ . '/../public/404.html';
    if (file_exists($notFoundFile)) {
        readfile($notFoundFile);
    } else {
        echo 'Not Found';
    }
    exit;
}