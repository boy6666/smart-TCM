<?php
// 简单的搜索页面，支持搜索中医科普和中药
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
    $header = '<!DOCTYPE html>
    <html lang="zh-CN">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>搜索 - 智慧中医平台</title>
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
                width: 500px;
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
            
            /* 结果部分 */
            .result-section {
                margin: 30px 0;
            }
            
            .result-section h3 {
                color: #4CAF50;
                margin-bottom: 20px;
                font-size: 20px;
                padding-bottom: 10px;
                border-bottom: 2px solid #e8f5e8;
            }
            
            /* 结果项样式 */
            .result-item {
                background-color: white;
                border-radius: 8px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
                padding: 20px;
                margin-bottom: 15px;
                transition: all 0.3s ease;
            }
            
            .result-item:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            }
            
            .result-item h4 {
                color: #333;
                margin-bottom: 10px;
                font-size: 18px;
            }
            
            .result-item h4 a {
                color: #4CAF50;
                text-decoration: none;
                transition: color 0.3s ease;
            }
            
            .result-item h4 a:hover {
                color: #3d8b40;
            }
            
            .result-item .meta-info {
                color: #666;
                font-size: 14px;
                margin-bottom: 10px;
            }
            
            /* 标题样式 */
            h2 {
                color: #4CAF50;
                margin-bottom: 20px;
                font-size: 24px;
                text-align: center;
                padding: 20px 0;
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
            .search-form,
            .result-item {
                animation: fadeIn 0.5s ease-out;
            }
        </style>
    </head>
    <body>
        <div class="header">
            <h1>智慧中医平台 - 搜索</h1>
        </div>
        <div class="nav">
            <div class="nav-container">
                <div class="nav-left">
                    <a href="index.php">首页</a>
                    <a href="herbs.php">中药库</a>';
    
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
        <div class="footer">
            <p>&copy; 2024 智慧中医平台 - 传统中医文化传承与创新</p>
        </div>
    </body>
    </html>';
}

// 显示搜索结果
function showSearchResults($conn, $keyword) {
    echo '<div class="search-form">
        <form method="GET" action="search.php">
            <input type="text" name="keyword" placeholder="搜索中医科普或中药" value="' . htmlspecialchars($keyword) . '">
            <button type="submit" class="btn">搜索</button>
        </form>
    </div>';
    
    if (empty($keyword)) {
        return;
    }
    
    $keyword = mysqli_real_escape_string($conn, $keyword);
    
    // 搜索中医科普
    $sql = "SELECT id, title, excerpt, category, author, created_at FROM articles WHERE title LIKE '%$keyword%' OR excerpt LIKE '%$keyword%' OR category LIKE '%$keyword%'";
    $kepu_result = mysqli_query($conn, $sql);
    
    // 搜索中药
    $sql = "SELECT id, name, alias, efficacy FROM herbs WHERE name LIKE '%$keyword%' OR alias LIKE '%$keyword%' OR efficacy LIKE '%$keyword%'";
    $herb_result = mysqli_query($conn, $sql);
    
    echo '<h2>搜索结果: "' . htmlspecialchars($keyword) . '"</h2>';
    
    // 显示中医科普搜索结果
    echo '<div class="result-section">
        <h3>中医科普</h3>';
    
    if (mysqli_num_rows($kepu_result) > 0) {
        while ($row = mysqli_fetch_assoc($kepu_result)) {
            echo '<div class="result-item">
                <h4><a href="kepu_detail.php?id=' . $row['id'] . '">' . htmlspecialchars($row['title']) . '</a></h4>
                <div class="meta-info">分类: ' . htmlspecialchars($row['category']) . ' | 作者: ' . htmlspecialchars($row['author']) . ' | 发布日期: ' . date('Y-m-d', strtotime($row['created_at'])) . '</div>
                <p>' . htmlspecialchars($row['excerpt']) . '</p>
            </div>';
        }
    } else {
        echo '<div class="result-item">未找到相关中医科普内容</div>';
    }
    
    echo '</div>';
    
    // 显示中药搜索结果
    echo '<div class="result-section">
        <h3>中药</h3>';
    
    if (mysqli_num_rows($herb_result) > 0) {
        while ($row = mysqli_fetch_assoc($herb_result)) {
            echo '<div class="result-item">
                <h4><a href="herb_detail.php?id=' . $row['id'] . '">' . htmlspecialchars($row['name']) . '</a></h4>';
            if (!empty($row['alias'])) {
                echo '<div class="meta-info">别名: ' . htmlspecialchars($row['alias']) . '</div>';
            }
            echo '<p>' . htmlspecialchars($row['efficacy']) . '</p>
            </div>';
        }
    } else {
        echo '<div class="result-item">未找到相关中药</div>';
    }
    
    echo '</div>';

    
    mysqli_free_result($kepu_result);
    mysqli_free_result($herb_result);
}

// 获取搜索关键词
$keyword = $_GET['keyword'] ?? '';

// 主页面内容
echo getHeader();
showSearchResults($conn, $keyword);
echo getFooter();

// 关闭数据库连接
mysqli_close($conn);
?>