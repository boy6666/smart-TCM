<?php
// 简单的登录页面
 session_start();

$error = '';

// 如果表单已提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 简单的表单验证
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = '用户名和密码不能为空';
    } else {
        // 连接数据库
        $conn = mysqli_connect('localhost', 'root', 'root', 'tcm_platform', '3306');
        if (!$conn) {
            die("数据库连接失败: " . mysqli_connect_error());
        }
        mysqli_set_charset($conn, 'utf8mb4');
        
        // 简单的SQL查询，查找用户
        $sql = "SELECT id, username, email, avatar FROM user WHERE username = '$username' AND password = '$password'";
        $result = mysqli_query($conn, $sql);
        
        if (mysqli_num_rows($result) === 1) {
            // 用户存在，登录成功
            $user = mysqli_fetch_assoc($result);
            $_SESSION['user'] = $user;
            
            // 跳转到首页
            header('Location: index.php');
            exit();
        } else {
            // 登录失败，跳转到注册页面
            $error = '无效的用户名和密码，即将跳转到注册页面...';
            header('Refresh: 3; URL=register.php');
        }
        
        mysqli_free_result($result);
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
        <title>登录 - 智慧中医平台</title>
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
            .form-group input { width: 100%; padding: 8px; box-sizing: border-box; }
            .btn { background-color: #4CAF50; color: white; padding: 10px 16px; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
            .btn:hover { background-color: #45a049; }
            .error { color: red; margin: 10px 0; }
        </style>
    </head>
    <body>
        <div class="header">
            <h1>智慧中医平台 - 登录</h1>
        </div>
        <div class="nav">
            <a href="index.php">首页</a>
            <a href="herbs.php">中药库</a>
            <div class="nav-right">
                <a href="register.php">注册</a>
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

// 登录表单
echo '<h2>用户登录</h2>
<form method="POST" action="login.php">
    <div class="form-group">
        <label for="username">用户名:</label>
        <input type="text" id="username" name="username" required>
    </div>
    <div class="form-group">
        <label for="password">密码:</label>
        <input type="password" id="password" name="password" required>
    </div>
    <div class="form-group">
        <button type="submit" class="btn">登录</button>
    </div>
</form>';

echo getFooter();
?>