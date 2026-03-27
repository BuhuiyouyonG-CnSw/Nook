<?php
/**
 * 会话管理文件
 * 负责启动 session，设置安全 cookie 属性，检查会话超时
 * 可移植性：所有配置通过常量或函数定义，不依赖具体路径（为 docker 部署准备）
 */

// 如果尚未定义会话超时时间（秒），则设置默认值（6小时）
if (!defined('SESSION_TIMEOUT')) {
    define('SESSION_TIMEOUT', 21600); // 6 * 60 * 60
}

// 自动检测当前是否使用 HTTPS（支持反向代理）
function is_https() {
    // 检查标准 HTTPS 环境变量
    if (!empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off') {
        return true;
    }
    // 检查代理设置的 X-Forwarded-Proto 头
    if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https') {
        return true;
    }
    return false;
}

// 启动 session 前设置 cookie 参数（确保 HttpOnly, Secure, SameSite）
function set_secure_session_cookie() {
    // 获取当前会话的 cookie 参数
    $cookieParams = session_get_cookie_params();
    
    // 根据当前请求是否使用 HTTPS 决定 Secure 标志
    $secure = is_https();
    $httponly = true;      // 防止 JavaScript 访问
    $samesite = 'Strict';  // 严格模式，如需跨站跳转可改为 Lax
    
    // 设置新的 cookie 参数
    session_set_cookie_params([
        'lifetime' => $cookieParams['lifetime'],
        'path'     => $cookieParams['path'],
        'domain'   => $cookieParams['domain'],
        'secure'   => $secure,
        'httponly' => $httponly,
        'samesite' => $samesite
    ]);
}

// 启动 session（必须在任何输出前调用）
set_secure_session_cookie();
session_start();

/**
 * 检查会话是否超时
 * 如果超时则销毁会话并返回 false，否则更新最后活动时间并返回 true
 */
function check_session_timeout() {
    // 如果用户未登录，无需检查
    if (!isset($_SESSION['user_id'])) {
        return true;
    }
    
    // 如果 last_activity 不存在，视为异常，销毁会话
    if (!isset($_SESSION['last_activity'])) {
        session_destroy();
        return false;
    }
    
    $elapsed = time() - $_SESSION['last_activity'];
    if ($elapsed > SESSION_TIMEOUT) {
        // 超时，清除会话并返回 false
        session_destroy();
        return false;
    }
    
    // 未超时，更新最后活动时间
    $_SESSION['last_activity'] = time();
    return true;
}

// 注意：这里不自动重定向，而是让调用方根据返回值决定，更灵活