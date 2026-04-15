<?php
// 简单的中医科普详情页面
 session_start();

// 获取文章ID
$article_id = $_GET['id'] ?? '';

if (empty($article_id)) {
    echo '缺少文章ID';
    exit;
}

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
        <title>中医科普详情 - 智慧中医平台</title>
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
            
            /* 图片样式 */
            .article-image {
                max-width: 100%;
                height: auto;
                border-radius: 8px;
                margin: 20px 0;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            }
            
            /* 登录提示样式 */
            .login-prompt {
                background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                padding: 30px;
                border-radius: 8px;
                text-align: center;
                border: 2px solid #dee2e6;
            }
            
            /* 元信息样式 */
            .meta-info {
                color: #666;
                font-size: 14px;
                margin: 20px 0;
                padding: 15px;
                background-color: #f8f9fa;
                border-radius: 8px;
                text-align: center;
            }
            
            /* 详情部分样式 */
            .detail-section {
                margin: 30px 0;
            }
            
            /* 标题样式 */
            h2 {
                color: #4CAF50;
                margin-bottom: 20px;
                font-size: 28px;
                text-align: center;
                padding-bottom: 15px;
                border-bottom: 2px solid #e8f5e8;
            }
            
            h3 {
                color: #4CAF50;
                margin: 25px 0 15px;
                font-size: 22px;
            }
            
            /* 段落样式 */
            p {
                margin: 15px 0;
                line-height: 1.8;
                text-align: justify;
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
                
                h2 {
                    font-size: 24px;
                }
                
                h3 {
                    font-size: 18px;
                }
            }
            
            /* 动画效果 */
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
            
            .card,
            .login-prompt {
                animation: fadeIn 0.5s ease-out;
            }
        </style>
    </head>
    <body>
        <div class="header">
            <h1>智慧中医平台 - 中医科普详情</h1>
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

// 显示中医科普详情
function showKepuDetail($conn, $article_id) {
    // 简单的SQL查询，获取文章详情
    $sql = "SELECT * FROM articles WHERE id = $article_id AND is_published = 1";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) === 1) {
        $article = mysqli_fetch_assoc($result);
        
        echo '<div class="card">';
        echo '<h2>' . htmlspecialchars($article['title']) . '</h2>';
        
        // 显示元信息
        echo '<div class="meta-info">';
        echo '分类: ' . htmlspecialchars($article['category']) . ' | ';
        echo '作者: ' . htmlspecialchars($article['author']) . ' | ';
        echo '发布日期: ' . date('Y-m-d', strtotime($article['created_at'])) . ' | ';
        echo '浏览量: ' . $article['views'];
        echo '</div>';
        
        // 如果有图片，显示图片
        if (!empty($article['image'])) {
            echo '<img src="' . htmlspecialchars($article['image']) . '" alt="' . htmlspecialchars($article['title']) . '" class="article-image">';
        }
        
        // 显示摘要
        if (!empty($article['excerpt'])) {
            echo '<div class="detail-section">
                <h3>简介</h3>
                <p>' . htmlspecialchars($article['excerpt']) . '</p>
            </div>';
        }
        
        // 显示详情内容（需要登录）
        if (isset($_SESSION['user'])) {
            // 用户已登录，显示完整内容
            if (!empty($article['content'])) {
                echo '<div class="detail-section">
                    <h3>详情内容</h3>
                    <div style="text-align: justify; line-height: 1.8; font-size: 16px;">' . htmlspecialchars($article['content']) . '</div>
                </div>';
            }
        } else {
            // 用户未登录，显示登录提示
            echo '<div class="login-prompt">
                <h3>登录查看完整内容</h3>
                <p>中医科普详情需要登录后才能查看，请先登录</p>
                <a href="login.php?redirect=kepu_detail.php?id=' . $article_id . '" class="btn">立即登录</a>
            </div>';
        }
        
        echo '<div style="text-align: center; margin-top: 30px;">';
        echo '<a href="index.php" class="btn">返回首页</a>';
        echo '</div>';
        echo '</div>';
    } else {
        echo '<div class="card" style="text-align: center; padding: 50px;">';
        echo '<p>未找到该文章或文章未发布</p>';
        echo '<div style="margin-top: 20px;">';
        echo '<a href="index.php" class="btn">返回首页</a>';
        echo '</div>';
        echo '</div>';
    }
    
    mysqli_free_result($result);
}

// 主页面内容
echo getHeader();
showKepuDetail($conn, $article_id);
echo getFooter();

// 关闭数据库连接
mysqli_close($conn);
?>