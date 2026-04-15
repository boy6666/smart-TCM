<?php
// 简单的注册页面
 session_start();

$error = '';
$success = '';

// 如果表单已提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 简单的表单验证
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $address = $_POST['address'] ?? '';
    
    // 验证用户名：首字母必须是字母
    if (empty($username) || !preg_match('/^[a-zA-Z]/', $username)) {
        $error = '用户名不能为空且首字母必须是字母';
    }
    // 验证密码：6-8位且两次密码一致
    elseif (empty($password) || strlen($password) < 6 || strlen($password) > 8) {
        $error = '密码必须是6-8位';
    }
    elseif ($password !== $confirm_password) {
        $error = '两次密码输入不一致';
    }
    // 验证邮箱格式
    elseif (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = '邮箱格式不正确';
    }
    else {
        // 连接数据库
        $conn = mysqli_connect('localhost', 'root', 'root', 'tcm_platform', '3306');
        if (!$conn) {
            die("数据库连接失败: " . mysqli_connect_error());
        }
        mysqli_set_charset($conn, 'utf8mb4');
        
        // 检查用户名是否已存在
        $check_sql = "SELECT id FROM user WHERE username = '$username'";
        $check_result = mysqli_query($conn, $check_sql);
        
        if (mysqli_num_rows($check_result) > 0) {
            $error = '用户名已存在';
        } else {
            // 插入新用户
            $sql = "INSERT INTO user (username, email, password, created_at, updated_at) VALUES ('$username', '$email', '$password', NOW(), NOW())";
            
            if (mysqli_query($conn, $sql)) {
                $success = '注册成功！即将跳转到登录页面...';
                header('Refresh: 3; URL=login.php');
            } else {
                $error = '注册失败: ' . mysqli_error($conn);
            }
        }
        
        mysqli_free_result($check_result);
        mysqli_close($conn);
    }
}

// 简单的页面头部
function getHeader() {
    return '<!DOCTYPE html>
    <html lang="zh-CN">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>注册 - 智慧中医平台</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
            .header { background-color: #4CAF50; color: white; padding: 15px; text-align: center; }
            .nav { background-color: #333; overflow: hidden; }
            .nav a { float: left; display: block; color: white; text-align: center; padding: 14px 16px; text-decoration: none; }
            .nav a:hover { background-color: #ddd; color: black; }
            .nav-right { float: right; }
            .container { padding: 20px; max-width: 400px; margin: 0 auto; }
            .form-group { margin: 15px 0; }
            .form-group label { display: block; margin-bottom: 5px; }
            .form-group input, .form-group textarea { width: 100%; padding: 8px; box-sizing: border-box; }
            .btn { background-color: #4CAF50; color: white; padding: 10px 16px; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
            .btn:hover { background-color: #45a049; }
            .error { color: red; margin: 10px 0; }
            .success { color: green; margin: 10px 0; }
        </style>
    </head>
    <body>
        <div class="header">
            <h1>智慧中医平台 - 注册</h1>
        </div>
        <div class="nav">
            <a href="index.php">首页</a>
            <a href="herbs.php">中药库</a>
            <div class="nav-right">
                <a href="login.php">登录</a>
            </div>
        </div>
        <div class="container">';
}

// 简单的页面底部
function getFooter() {
    return '</div>
    </body>
    </html>';
}

// 主页面内容
echo getHeader();

// 显示错误信息
if (!empty($error)) {
    echo '<div class="error">' . htmlspecialchars($error) . '</div>';
}

// 显示成功信息
if (!empty($success)) {
    echo '<div class="success">' . htmlspecialchars($success) . '</div>';
}

// 注册表单
echo '<h2>用户注册</h2>
<form method="POST" action="register.php">
    <div class="form-group">
        <label for="username">用户名:</label>
        <input type="text" id="username" name="username" required placeholder="首字母必须是字母">
    </div>
    <div class="form-group">
        <label for="email">邮箱:</label>
        <input type="email" id="email" name="email" required placeholder="请输入有效的邮箱地址">
    </div>
    <div class="form-group">
        <label for="password">密码:</label>
        <input type="password" id="password" name="password" required placeholder="6-8位密码">
    </div>
    <div class="form-group">
        <label for="confirm_password">确认密码:</label>
        <input type="password" id="confirm_password" name="confirm_password" required>
    </div>
    <div class="form-group">
        <label for="address">常用地址:</label>
        <textarea id="address" name="address" rows="3" placeholder="请输入您的常用地址"></textarea>
    </div>
    <div class="form-group">
        <button type="submit" class="btn">注册</button>
    </div>
</form>';

echo getFooter();
?>