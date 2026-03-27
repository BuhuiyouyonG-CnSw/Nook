<?php
/**
 * 身份验证文件（用于后台页面）
 * 前提：session 已启动，$pdo 已存在（由 init.php 保证）
 */

// 检查是否已登录
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// 检查会话超时
if (!check_session_timeout()) {
    header('Location: login.php?timeout=1');
    exit;
}