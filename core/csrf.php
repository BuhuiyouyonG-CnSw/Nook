<?php
/**
 * CSRF 防护（基于 HMAC 的无状态 token）
 * 依赖 CSRF_SECRET 常量
 */

if (!defined('CSRF_TOKEN_LIFETIME')) {
    define('CSRF_TOKEN_LIFETIME', 86400); // 24 小时
}

/**
 * 生成 CSRF token
 * @param string $action 操作标识（如 'new_post', 'edit_post'）
 * @param int|null $user_id 用户ID（不传则从 session 获取）
 * @return string token（格式: 时间戳|签名）
 */
function generate_csrf_token($action, $user_id = null) {
    if ($user_id === null) {
        $user_id = $_SESSION['user_id'] ?? 0;
    }
    $timestamp = time();
    $data = $user_id . '|' . $timestamp . '|' . $action;
    $signature = hash_hmac('sha256', $data, CSRF_SECRET);
    return $timestamp . '|' . $signature;
}

/**
 * 验证 CSRF token
 * @param string $token 待验证的 token
 * @param string $action 操作标识（必须与生成时一致）
 * @param int|null $user_id 用户ID（不传则从 session 获取）
 * @return bool 验证是否通过
 */
function verify_csrf_token($token, $action, $user_id = null) {
    if (empty($token)) {
        return false;
    }
    $parts = explode('|', $token);
    if (count($parts) !== 2) {
        return false;
    }
    list($timestamp, $signature) = $parts;
    $timestamp = (int)$timestamp;
    
    // 检查时效
    if (time() - $timestamp > CSRF_TOKEN_LIFETIME) {
        return false;
    }
    
    if ($user_id === null) {
        $user_id = $_SESSION['user_id'] ?? 0;
    }
    
    $data = $user_id . '|' . $timestamp . '|' . $action;
    $expected = hash_hmac('sha256', $data, CSRF_SECRET);
    return hash_equals($expected, $signature); // 防止时序攻击
}