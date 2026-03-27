<?php
/**
 * IP 黑名单管理
 * 依赖数据库连接 $pdo
 */

function get_client_ip() {
    $ip = $_SERVER['REMOTE_ADDR'];
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        $ip = trim($ips[0]);
    }
    return $ip;
}

/**
 * 检查当前 IP 是否被封禁
 * @return bool true=被封禁, false=未封禁
 */
function is_ip_banned() {
    global $pdo;
    $ip = get_client_ip();
    $stmt = $pdo->prepare("SELECT 1 FROM banned_ips WHERE ip = ? AND is_banned = 1");
    $stmt->execute([$ip]);
    return (bool)$stmt->fetch();
}

/**
 * 记录登录失败（增加失败次数，达到阈值则封禁）
 */
function record_login_failure() {
    global $pdo;
    $ip = get_client_ip();
    $threshold = 10;
    
    // 检查是否已存在该 IP
    $stmt = $pdo->prepare("SELECT fail_count, is_banned FROM banned_ips WHERE ip = ?");
    $stmt->execute([$ip]);
    $row = $stmt->fetch();
    
    if ($row) {
        // 已存在记录
        if ($row['is_banned']) {
            // 已经封禁，无需再操作
            return;
        }
        $new_count = $row['fail_count'] + 1;
        if ($new_count >= $threshold) {
            // 达到阈值，封禁
            $update = $pdo->prepare("UPDATE banned_ips SET fail_count = ?, is_banned = 1, banned_at = NOW() WHERE ip = ?");
            $update->execute([$new_count, $ip]);
        } else {
            // 未达阈值，仅增加次数
            $update = $pdo->prepare("UPDATE banned_ips SET fail_count = ? WHERE ip = ?");
            $update->execute([$new_count, $ip]);
        }
    } else {
        // 新 IP，插入记录，失败次数为 1，未封禁
        $insert = $pdo->prepare("INSERT INTO banned_ips (ip, fail_count, is_banned) VALUES (?, 1, 0)");
        $insert->execute([$ip]);
    }
}