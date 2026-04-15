<?php
// 简单的智慧中医平台首页
// 启用会话
 session_start();

// 简单的数据库连接
$conn = mysqli_connect('localhost', 'root', 'root', 'tcm_platform', '3306');
if (!$conn) {
    die("数据库连接失败: " . mysqli_connect_error());
}

// 设置字符集
mysqli_set_charset($conn, 'utf8mb4');

// 美化的页面头部
function getHeader() {
    global $conn;
    $header = '<!DOCTYPE html>
    <html lang="zh-CN">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>智慧中医平台</title>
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
                max-width: 1200px;
                margin: 30px auto;
                padding: 0 20px;
            }
            
            /* 卡片样式 */
            .card {
                background-color: white;
                border-radius: 10px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
                padding: 25px;
                margin-bottom: 25px;
                transition: transform 0.2s ease, box-shadow 0.2s ease;
            }
            
            .card:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
            }
            
            /* 按钮样式 */
            .btn {
                background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
                color: white;
                padding: 10px 20px;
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
            
            /* 网格布局 */
            .grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
                gap: 25px;
            }
            
            /* 搜索表单 */
            .search-form {
                background-color: white;
                border-radius: 10px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
                padding: 25px;
                margin-bottom: 30px;
                text-align: center;
            }
            
            .search-form input {
                padding: 12px 15px;
                border: 2px solid #e9ecef;
                border-radius: 6px 0 0 6px;
                font-size: 14px;
                width: 400px;
                max-width: 100%;
                transition: all 0.3s ease;
            }
            
            .search-form input:focus {
                outline: none;
                border-color: #4CAF50;
                box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
            }
            
            .search-form button {
                background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
                color: white;
                padding: 12px 25px;
                border: none;
                border-radius: 0 6px 6px 0;
                cursor: pointer;
                font-size: 14px;
                font-weight: 500;
                transition: all 0.3s ease;
                margin-left: -5px;
                box-shadow: 0 2px 8px rgba(76, 175, 80, 0.3);
            }
            
            .search-form button:hover {
                background: linear-gradient(135deg, #45a049 0%, #3d8b40 100%);
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(76, 175, 80, 0.4);
            }
            
            /* 图片样式 */
            img {
                max-width: 100%;
                height: auto;
                border-radius: 8px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
                margin-bottom: 15px;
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
                
                .grid {
                    grid-template-columns: 1fr;
                }
                
                .search-form input {
                    width: 100%;
                    border-radius: 6px;
                    margin-bottom: 10px;
                }
                
                .search-form button {
                    border-radius: 6px;
                    margin-left: 0;
                    width: 100%;
                }
            }
            
            /* 动画效果 */
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
            
            .card,
            .search-form {
                animation: fadeIn 0.5s ease-out;
            }
        </style>
    </head>
    <body>
        <div class="header">
            <h1>智慧中医平台</h1>
        </div>
        <div class="nav">
            <div class="nav-container">
                <div class="nav-left">
                    <a href="index.php">首页</a>
                    <a href="herbs.php">中药库</a>
                </div>';
    
    // 如果用户已登录，显示用户信息和管理链接
    if (isset($_SESSION['user'])) {
        $user = $_SESSION['user'];
        $header .= '<div class="nav-right">
            <a href="profile.php">欢迎, ' . htmlspecialchars($user['username']) . '</a>
            <a href="management.php">内容管理</a>
            <a href="logout.php">退出</a>
        </div>';
    } else {
        // 未登录，显示登录注册链接
        $header .= '<div class="nav-right">
            <a href="login.php">登录</a>
            <a href="register.php">注册</a>
        </div>';
    }
    
    $header .= '</div>
        </div>
        <div class="container">';
    
    return $header;
}

// 美化的页面底部
function getFooter() {
    return '</div>
        <div class="footer" style="
            background-color: #343a40;
            color: white;
            padding: 30px 0;
            text-align: center;
            margin-top: 50px;
            font-size: 14px;
        ">
            <p>&copy; 2024 智慧中医平台 - 传统中医文化传承与创新</p>
        </div>
    </body>
    </html>';
}

// 显示中医科普列表
function showKepuList($conn) {
    $sql = "SELECT id, title, excerpt, category, author, image, views, created_at FROM articles WHERE is_published = 1 ORDER BY created_at DESC LIMIT 10";
    $result = mysqli_query($conn, $sql);
    
    echo '<h2>中医科普</h2>';
    echo '<div class="grid">';
    
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<div class="card">';
            if (!empty($row['image'])) {
                echo '<img src="' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['title']) . '" style="max-width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 15px;">';
            }
            echo '<h3 style="color: #4CAF50; margin-bottom: 15px; font-size: 20px; text-align: center;">' . htmlspecialchars($row['title']) . '</h3>';
            echo '<div style="background-color: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 15px;">';
            echo '<p style="margin-bottom: 8px;"><strong style="color: #4CAF50;">分类:</strong> ' . htmlspecialchars($row['category']) . '</p>';
            echo '<p style="margin-bottom: 8px;"><strong style="color: #4CAF50;">作者:</strong> ' . htmlspecialchars($row['author']) . '</p>';
            echo '<p style="margin-bottom: 8px;"><strong style="color: #4CAF50;">发布日期:</strong> ' . date('Y-m-d', strtotime($row['created_at'])) . '</p>';
            echo '<p style="margin-bottom: 8px;"><strong style="color: #4CAF50;">浏览量:</strong> ' . $row['views'] . '</p>';
            echo '</div>';
            echo '<p style="line-height: 1.8; margin-bottom: 20px; text-align: center;">' . htmlspecialchars($row['excerpt']) . '</p>';
            echo '<div style="text-align: center;">';
            echo '<a href="kepu_detail.php?id=' . $row['id'] . '" class="btn">查看详情</a>';
            echo '</div>';
            echo '</div>';
        }
    } else {
        echo '<div class="card" style="text-align: center; padding: 50px;">';
        echo '<p>暂无中医科普内容</p>';
        echo '</div>';
    }
    
    echo '</div>';
    mysqli_free_result($result);
}

// 主页面内容
echo getHeader();

// 搜索表单
echo '<div class="search-form">
    <form method="GET" action="search.php">
        <input type="text" name="keyword" placeholder="搜索中医科普或中药" style="padding: 8px; width: 400px;">
        <button type="submit" class="btn">搜索</button>
    </form>
</div>';

showKepuList($conn);
echo getFooter();

// 关闭数据库连接
mysqli_close($conn);
?>