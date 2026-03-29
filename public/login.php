<?php
require __DIR__ . '/../core/init.php';

// 1. 检查 IP 是否已被封禁（is_banned = 1）
if (is_ip_banned()) {
    die('您的 IP 已被封禁，请联系管理员。');
}

// 2. 如果用户已经登录且未超时，直接跳转后台
if (isset($_SESSION['user_id']) && check_session_timeout()) {
    header('Location: admin.php');
    exit;
}

// 超时提示
$timeout_msg = isset($_GET['timeout']) ? '您的会话已超时，请重新登录。' : '';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = '用户名和密码不能为空';
    } else {
        $stmt = $pdo->prepare("SELECT id, password FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // 登录成功，清除该 IP 的所有封禁记录
            $delStmt = $pdo->prepare("DELETE FROM banned_ips WHERE ip = ?");
            $delStmt->execute([get_client_ip()]);

            // 防止会话固定
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['last_activity'] = time();

            header('Location: admin.php');
            exit;
        } else {
            // 登录失败，记录失败次数（达到阈值自动封禁）
            record_login_failure();
            $error = '用户名或密码错误';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>登录 - MyBlog</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .login-box { background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h1 style="border: none; text-align: center; margin-bottom: 30px;">登录</h1>
        <?php if ($timeout_msg): ?>
            <p style="color: red; margin-bottom: 20px;"><?= htmlspecialchars($timeout_msg) ?></p>
        <?php endif; ?>
        <?php if ($error): ?>
            <p style="color: red; margin-bottom: 20px;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <form method="post">
            <div class="form-group">
                <label for="username">用户名</label>
                <input type="text" name="username" id="username" required>
            </div>
            <div class="form-group">
                <label for="password">密码</label>
                <input type="password" name="password" id="password" required>
            </div>
            <button type="submit" class="btn" style="width: 100%;">登录</button>
        </form>
    </div>
</body>
</html>