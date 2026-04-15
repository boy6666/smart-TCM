<?php
// 个人中心页面
 session_start();

// 检查用户是否登录
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

// 数据库连接
$conn = mysqli_connect('localhost', 'root', 'root', 'tcm_platform', '3306');
if (!$conn) {
    die("数据库连接失败: " . mysqli_connect_error());
}
// 设置字符集
mysqli_set_charset($conn, 'utf8mb4');

// 获取当前用户信息
$user_id = $_SESSION['user']['id'];
$result = mysqli_query($conn, "SELECT * FROM user WHERE id = $user_id");
if (!$result) {
    die("查询用户信息失败: " . mysqli_error($conn));
}
$user = mysqli_fetch_assoc($result);
mysqli_free_result($result);

// 处理表单提交
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        
        if ($action === 'update_info') {
            // 修改个人信息
            $username = $_POST['username'] ?? '';
            $email = $_POST['email'] ?? '';
            
            if (empty($username) || empty($email)) {
                $message = '用户名和邮箱不能为空';
                $message_type = 'error';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $message = '邮箱格式不正确';
                $message_type = 'error';
            } else {
                $sql = "UPDATE user SET username='$username', email='$email' WHERE id=$user_id";
                if (mysqli_query($conn, $sql)) {
                    $message = '个人信息更新成功';
                    $message_type = 'success';
                    // 更新session中的用户信息
                    $_SESSION['user']['username'] = $username;
                    $_SESSION['user']['email'] = $email;
                    // 重新获取用户信息
                    $result = mysqli_query($conn, "SELECT * FROM user WHERE id = $user_id");
                    $user = mysqli_fetch_assoc($result);
                    mysqli_free_result($result);
                } else {
                    $message = '更新失败: ' . mysqli_error($conn);
                    $message_type = 'error';
                }
            }
        } elseif ($action === 'change_password') {
            // 修改密码
            $old_password = $_POST['old_password'] ?? '';
            $new_password = $_POST['new_password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';
            
            if (empty($old_password) || empty($new_password) || empty($confirm_password)) {
                $message = '所有密码字段不能为空';
                $message_type = 'error';
            } elseif ($new_password !== $confirm_password) {
                $message = '两次输入的新密码不一致';
                $message_type = 'error';
            } elseif (strlen($new_password) < 6) {
                $message = '新密码长度不能少于6位';
                $message_type = 'error';
            } else {
                // 验证旧密码
                $sql = "SELECT password FROM user WHERE id=$user_id";
                $result = mysqli_query($conn, $sql);
                $row = mysqli_fetch_assoc($result);
                mysqli_free_result($result);
                
                // 注意：这里假设密码是明文存储的，实际项目中应该使用密码哈希
                if ($old_password === $row['password']) {
                    // 更新密码
                    $sql = "UPDATE user SET password='$new_password' WHERE id=$user_id";
                    if (mysqli_query($conn, $sql)) {
                        $message = '密码修改成功';
                        $message_type = 'success';
                    } else {
                        $message = '密码修改失败: ' . mysqli_error($conn);
                        $message_type = 'error';
                    }
                } else {
                    $message = '原密码不正确';
                    $message_type = 'error';
                }
            }
        }
    }
}

// 美化的页面头部
function getHeader() {
    $user = $_SESSION['user'];
    $header = '<!DOCTYPE html>
    <html lang="zh-CN">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>个人中心 - 智慧中医平台</title>
        <style>
            /* 全局样式 */
            * {
                box-sizing: border-box;
                margin: 0;
                padding: 0;
            }
            
            body {
                font-family: "Microsoft YaHei", "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
                background-color: #f8f9fa;
                color: #333;
                line-height: 1.6;
            }
            
            /* 头部样式 */
            .header {
                background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
                color: white;
                padding: 30px 0;
                text-align: center;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            }
            
            .header h1 {
                font-size: 32px;
                font-weight: 700;
                margin: 0;
                text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            }
            
            /* 导航样式 */
            .nav {
                background-color: white;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.08);
                position: sticky;
                top: 0;
                z-index: 100;
            }
            
            .nav-container {
                max-width: 1200px;
                margin: 0 auto;
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 0 20px;
            }
            
            .nav-left, .nav-right {
                display: flex;
                align-items: center;
            }
            
            .nav a {
                color: #555;
                text-decoration: none;
                padding: 15px 20px;
                display: block;
                transition: all 0.3s ease;
                font-weight: 500;
            }
            
            .nav a:hover {
                color: #4CAF50;
                background-color: #f0f7f0;
            }
            
            .nav-right a {
                margin-left: 10px;
            }
            
            /* 容器样式 */
            .container {
                max-width: 800px;
                margin: 30px auto;
                padding: 0 20px;
            }
            
            /* 卡片样式 */
            .card {
                background-color: white;
                border-radius: 10px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
                padding: 30px;
                margin-bottom: 30px;
                transition: transform 0.2s ease, box-shadow 0.2s ease;
            }
            
            .card:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
            }
            
            .card h2 {
                color: #4CAF50;
                margin-bottom: 25px;
                font-size: 24px;
                border-bottom: 2px solid #e8f5e8;
                padding-bottom: 15px;
                text-align: center;
            }
            
            /* 按钮样式 */
            .btn {
                background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
                color: white;
                padding: 12px 25px;
                border: none;
                border-radius: 6px;
                cursor: pointer;
                text-decoration: none;
                display: inline-block;
                font-size: 14px;
                font-weight: 500;
                transition: all 0.3s ease;
                margin: 5px;
                box-shadow: 0 2px 8px rgba(76, 175, 80, 0.3);
            }
            
            .btn:hover {
                background: linear-gradient(135deg, #45a049 0%, #3d8b40 100%);
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(76, 175, 80, 0.4);
            }
            
            /* 表单样式 */
            .form-group {
                margin: 20px 0;
            }
            
            .form-group label {
                display: block;
                margin-bottom: 10px;
                font-weight: 600;
                color: #555;
                font-size: 14px;
            }
            
            .form-group input {
                width: 100%;
                padding: 12px 15px;
                border: 2px solid #e9ecef;
                border-radius: 6px;
                font-size: 14px;
                transition: all 0.3s ease;
                font-family: inherit;
            }
            
            .form-group input:focus {
                outline: none;
                border-color: #4CAF50;
                box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
            }
            
            /* 消息样式 */
            .message {
                padding: 15px 20px;
                margin: 20px 0;
                border-radius: 6px;
                font-weight: 500;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
                text-align: center;
            }
            
            .success {
                background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
                color: #155724;
                border: 1px solid #c3e6cb;
            }
            
            .error {
                background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
                color: #721c24;
                border: 1px solid #f5c6cb;
            }
            
            /* 页脚样式 */
            .footer {
                background-color: #343a40;
                color: white;
                padding: 30px 0;
                text-align: center;
                margin-top: 50px;
                font-size: 14px;
            }
            
            /* 响应式设计 */
            @media (max-width: 768px) {
                .nav-container {
                    flex-direction: column;
                    align-items: flex-start;
                }
                
                .nav-left,
                .nav-right {
                    flex-direction: column;
                    width: 100%;
                }
                
                .nav a {
                    padding: 12px 15px;
                    width: 100%;
                }
                
                .container {
                    padding: 0 15px;
                    margin: 15px auto;
                }
                
                .card {
                    padding: 20px;
                }
            }
            
            /* 动画效果 */
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
            
            .card,
            .message {
                animation: fadeIn 0.5s ease-out;
            }
        </style>
    </head>
    <body>
        <div class="header">
            <h1>智慧中医平台 - 个人中心</h1>
        </div>
        <div class="nav">
            <div class="nav-container">
                <div class="nav-left">
                    <a href="index.php">首页</a>
                    <a href="herbs.php">中药库</a>
                </div>
                <div class="nav-right">
                    <a href="profile.php">欢迎, ' . htmlspecialchars($_SESSION['user']['username']) . '</a>
                    <a href="management.php">内容管理</a>
                    <a href="logout.php">退出</a>
                </div>
            </div>
        </div>
        <div class="container">';
    return $header;
}

// 美化的页面底部
function getFooter() {
    return '</div>
        <div class="footer">
            <p>&copy; 2024 智慧中医平台 - 传统中医文化传承与创新</p>
        </div>
    </body>
    </html>';
}

// 显示个人信息表单
function showProfileForm($user, $message, $message_type) {
    // 显示消息
    if (!empty($message)) {
        echo '<div class="message ' . $message_type . '">' . htmlspecialchars($message) . '</div>';
    }
    
    echo '<div class="card">
        <h2>个人信息</h2>
        <form method="POST" action="profile.php">
            <input type="hidden" name="action" value="update_info">
            <div class="form-group">
                <label for="username">用户名</label>
                <input type="text" id="username" name="username" value="' . htmlspecialchars($user['username']) . '" required>
            </div>
            <div class="form-group">
                <label for="email">邮箱</label>
                <input type="email" id="email" name="email" value="' . htmlspecialchars($user['email']) . '" required>
            </div>
            <div style="text-align: center; margin-top: 30px;">
                <button type="submit" class="btn">更新个人信息</button>
            </div>
        </form>
    </div>';
    
    echo '<div class="card">
        <h2>修改密码</h2>
        <form method="POST" action="profile.php">
            <input type="hidden" name="action" value="change_password">
            <div class="form-group">
                <label for="old_password">原密码</label>
                <input type="password" id="old_password" name="old_password" required>
            </div>
            <div class="form-group">
                <label for="new_password">新密码</label>
                <input type="password" id="new_password" name="new_password" minlength="6" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">确认新密码</label>
                <input type="password" id="confirm_password" name="confirm_password" minlength="6" required>
            </div>
            <div style="text-align: center; margin-top: 30px;">
                <button type="submit" class="btn">修改密码</button>
            </div>
        </form>
    </div>';
}

// 主页面内容
echo getHeader();
showProfileForm($user, $message, $message_type);
echo getFooter();

// 关闭数据库连接
mysqli_close($conn);
?>