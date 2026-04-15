<?php
// 简单的内容管理页面
 session_start();

// 检查用户是否登录
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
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
    $user = $_SESSION['user'];
    $header = '<!DOCTYPE html>
    <html lang="zh-CN">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>内容管理 - 智慧中医平台</title>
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
                padding: 20px 0;
                text-align: center;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            }
            
            .header h1 {
                font-size: 28px;
                font-weight: 600;
                margin: 0;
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
            
            .card h2 {
                color: #4CAF50;
                margin-bottom: 20px;
                font-size: 24px;
                border-bottom: 2px solid #e8f5e8;
                padding-bottom: 10px;
            }
            
            /* 标签页样式 */
            .tab {
                background-color: white;
                border-radius: 10px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
                margin-bottom: 25px;
                overflow: hidden;
            }
            
            .tab button {
                background-color: transparent;
                float: left;
                border: none;
                outline: none;
                cursor: pointer;
                padding: 18px 25px;
                transition: all 0.3s ease;
                font-size: 16px;
                font-weight: 500;
                color: #666;
                border-bottom: 3px solid transparent;
            }
            
            .tab button:hover {
                background-color: #f8f9fa;
                color: #4CAF50;
            }
            
            .tab button.active {
                background-color: #f0f7f0;
                color: #4CAF50;
                border-bottom-color: #4CAF50;
            }
            
            .tabcontent {
                display: none;
                background-color: white;
                border-radius: 0 0 10px 10px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
                padding: 30px;
                margin-top: -1px;
            }
            
            /* 表格样式 */
            table {
                width: 100%;
                border-collapse: collapse;
                margin: 25px 0;
                background-color: white;
                border-radius: 10px;
                overflow: hidden;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            }
            
            th, td {
                text-align: left;
                padding: 15px 20px;
                border-bottom: 1px solid #e9ecef;
            }
            
            th {
                background-color: #f0f7f0;
                color: #4CAF50;
                font-weight: 600;
                font-size: 14px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }
            
            tr:hover {
                background-color: #f8f9fa;
            }
            
            tr:last-child td {
                border-bottom: none;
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
            
            .btn-danger {
                background: linear-gradient(135deg, #f44336 0%, #da190b 100%);
                box-shadow: 0 2px 8px rgba(244, 67, 54, 0.3);
            }
            
            .btn-danger:hover {
                background: linear-gradient(135deg, #da190b 0%, #b71c1c 100%);
                box-shadow: 0 4px 12px rgba(244, 67, 54, 0.4);
            }
            
            .btn-secondary {
                background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
                box-shadow: 0 2px 8px rgba(108, 117, 125, 0.3);
            }
            
            .btn-secondary:hover {
                background: linear-gradient(135deg, #5a6268 0%, #495057 100%);
                box-shadow: 0 4px 12px rgba(108, 117, 125, 0.4);
            }
            
            /* 表单样式 */
            .form-group {
                margin: 20px 0;
            }
            
            .form-group label {
                display: block;
                margin-bottom: 8px;
                font-weight: 600;
                color: #555;
                font-size: 14px;
            }
            
            .form-group input,
            .form-group textarea,
            .form-group select {
                width: 100%;
                padding: 12px 15px;
                border: 2px solid #e9ecef;
                border-radius: 6px;
                font-size: 14px;
                transition: all 0.3s ease;
                font-family: inherit;
            }
            
            .form-group input:focus,
            .form-group textarea:focus,
            .form-group select:focus {
                outline: none;
                border-color: #4CAF50;
                box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
            }
            
            .form-group textarea {
                resize: vertical;
                min-height: 100px;
            }
            
            /* 消息样式 */
            .message {
                padding: 15px 20px;
                margin: 20px 0;
                border-radius: 6px;
                font-weight: 500;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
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
            
            /* 图片预览样式 */
            img {
                max-width: 100%;
                height: auto;
                border-radius: 6px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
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
                
                .tab button {
                    padding: 12px 15px;
                    font-size: 14px;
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
            .tab,
            .tabcontent {
                animation: fadeIn 0.5s ease-out;
            }
        </style>
    </head>
    <body>
        <div class="header">
            <h1>智慧中医平台 - 内容管理</h1>
        </div>
        <div class="nav">
            <div class="nav-container">
                <div class="nav-left">
                    <a href="index.php">首页</a>
                    <a href="herbs.php">中药库</a>
                </div>
                <div class="nav-right">
                    <a href="profile.php">欢迎, ' . htmlspecialchars($user['username']) . '</a>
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
        <script>
            // 标签页切换
            function openTab(evt, tabName) {
                var i, tabcontent, tablinks;
                tabcontent = document.getElementsByClassName("tabcontent");
                for (i = 0; i < tabcontent.length; i++) {
                    tabcontent[i].style.display = "none";
                }
                tablinks = document.getElementsByClassName("tablinks");
                for (i = 0; i < tablinks.length; i++) {
                    tablinks[i].className = tablinks[i].className.replace(" active", "");
                }
                document.getElementById(tabName).style.display = "block";
                evt.currentTarget.className += " active";
            }
            
            // 默认打开第一个标签页
            document.addEventListener("DOMContentLoaded", function() {
                document.getElementsByClassName("tablinks")[0].click();
            });
        </script>
    </body>
    </html>';
}

// 显示管理页面内容
function showManagementContent($conn) {
    // 显示用户信息
    $user = $_SESSION['user'];
    echo '<div class="card">
        <h2>管理中心</h2>
        <p>欢迎回来，' . htmlspecialchars($user['username']) . '！您可以在这里管理中医科普内容和中药信息。</p>
    </div>';
    
    // 标签页导航
    echo '<div class="tab">
        <button class="tablinks" onclick="openTab(event, &#39;kepuList&#39;)">中医科普管理</button>
        <button class="tablinks" onclick="openTab(event, &#39;herbList&#39;)">中药管理</button>
        <button class="tablinks" onclick="openTab(event, &#39;addKepu&#39;)">添加中医科普</button>
        <button class="tablinks" onclick="openTab(event, &#39;addHerb&#39;)">添加中药</button>
    </div>';
    
    // 中医科普列表
    echo '<div id="kepuList" class="tabcontent">
        <h3>中医科普列表</h3>';
    
    $sql = "SELECT id, title, category, author, views, created_at FROM articles ORDER BY created_at DESC";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        echo '<table>
            <tr>
                <th>标题</th>
                <th>分类</th>
                <th>作者</th>
                <th>浏览量</th>
                <th>创建时间</th>
                <th>操作</th>
            </tr>';
        
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<tr>
                <td>' . htmlspecialchars($row['title']) . '</td>
                <td>' . htmlspecialchars($row['category']) . '</td>
                <td>' . htmlspecialchars($row['author']) . '</td>
                <td>' . $row['views'] . '</td>
                <td>' . date('Y-m-d', strtotime($row['created_at'])) . '</td>
                <td>
                    <a href="management.php?action=edit_kepu&id=' . $row['id'] . '" class="btn btn-secondary">编辑</a>
                    <a href="management.php?action=delete_kepu&id=' . $row['id'] . '" class="btn btn-danger" onclick="return confirm(\'确定要删除这篇科普吗？\')">删除</a>
                </td>
            </tr>';
        }
        
        echo '</table>';
    } else {
        echo '<p>暂无中医科普内容</p>';
    }
    
    mysqli_free_result($result);
    echo '</div>';
    
    // 中药列表
    echo '<div id="herbList" class="tabcontent">
        <h3>中药列表</h3>';
    
    $sql = "SELECT id, name, efficacy FROM herbs ORDER BY name";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        echo '<table>
            <tr>
                <th>名称</th>
                <th>功效</th>
                <th>操作</th>
            </tr>';
        
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<tr>
                <td>' . htmlspecialchars($row['name']) . '</td>
                <td>' . htmlspecialchars($row['efficacy']) . '</td>
                <td>
                    <a href="management.php?action=edit_herb&id=' . $row['id'] . '" class="btn btn-secondary">编辑</a>
                    <a href="management.php?action=delete_herb&id=' . $row['id'] . '" class="btn btn-danger" onclick="return confirm(\'确定要删除这个中药吗？\')">删除</a>
                </td>
            </tr>';
        }
        
        echo '</table>';
    } else {
        echo '<p>暂无中药数据</p>';
    }
    
    mysqli_free_result($result);
    echo '</div>';
    
    // 添加中医科普
    echo '<div id="addKepu" class="tabcontent">
        <h3>添加中医科普</h3>
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="action" value="add_kepu">
            <div class="form-group">
                <label for="title">标题</label>
                <input type="text" id="title" name="title" required>
            </div>
            <div class="form-group">
                <label for="category">分类</label>
                <input type="text" id="category" name="category" required>
            </div>
            <div class="form-group">
                <label for="author">作者</label>
                <input type="text" id="author" name="author" required>
            </div>
            <div class="form-group">
                <label for="excerpt">简介</label>
                <textarea id="excerpt" name="excerpt" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label for="content">内容</label>
                <textarea id="content" name="content" rows="10"></textarea>
            </div>
            <div class="form-group">
                <label for="image">图片</label>
                <input type="file" id="image" name="image">
            </div>
            <div class="form-group">
                <label for="status">状态</label>
                <select id="status" name="status">
                    <option value="published">已发布</option>
                    <option value="draft">草稿</option>
                </select>
            </div>
            <div class="form-group">
                <button type="submit" class="btn">添加</button>
            </div>
        </form>
    </div>';
    
    // 添加中药
    echo '<div id="addHerb" class="tabcontent">
        <h3>添加中药</h3>
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="action" value="add_herb">
            <div class="form-group">
                <label for="herb_name">中药名</label>
                <input type="text" id="herb_name" name="name" required>
            </div>
            <div class="form-group">
                <label for="alias">别名</label>
                <input type="text" id="alias" name="alias">
            </div>
            <div class="form-group">
                <label for="latin">拉丁名</label>
                <input type="text" id="latin" name="latin">
            </div>
            <div class="form-group">
                <label for="efficacy">功效主治</label>
                <textarea id="efficacy" name="efficacy" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label for="taste">性味</label>
                <input type="text" id="taste" name="taste">
            </div>
            <div class="form-group">
                <label for="channels">归经</label>
                <input type="text" id="channels" name="channels">
            </div>
            <div class="form-group">
                <label for="image">图片</label>
                <input type="file" id="image" name="image">
            </div>
            <div class="form-group">
                <button type="submit" class="btn">添加</button>
            </div>
        </form>
    </div>';
}

// 显示中医科普编辑表单
function showEditKepuForm($conn, $id) {
    // 获取文章数据
    $sql = "SELECT * FROM articles WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    $article = mysqli_fetch_assoc($result);
    
    if (!$article) {
        echo '<p>未找到该文章</p>';
        return;
    }
    
    echo '<div class="card">
        <h2>编辑中医科普</h2>
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="action" value="update_kepu">
            <input type="hidden" name="id" value="' . $article['id'] . '">
            <div class="form-group">
                <label for="title">标题</label>
                <input type="text" id="title" name="title" value="' . htmlspecialchars($article['title']) . '" required>
            </div>
            <div class="form-group">
                <label for="category">分类</label>
                <input type="text" id="category" name="category" value="' . htmlspecialchars($article['category']) . '" required>
            </div>
            <div class="form-group">
                <label for="author">作者</label>
                <input type="text" id="author" name="author" value="' . htmlspecialchars($article['author']) . '" required>
            </div>
            <div class="form-group">
                <label for="excerpt">简介</label>
                <textarea id="excerpt" name="excerpt" rows="3">' . htmlspecialchars($article['excerpt']) . '</textarea>
            </div>
            <div class="form-group">
                <label for="content">内容</label>
                <textarea id="content" name="content" rows="10">' . htmlspecialchars($article['content']) . '</textarea>
            </div>
            <div class="form-group">
                <label for="image">图片</label>
                <input type="file" id="image" name="image">
                ' . (!empty($article['image']) ? '<p>当前图片: <img src="' . htmlspecialchars($article['image']) . '" style="max-width: 200px;"></p>' : '') . '
            </div>
            <div class="form-group">
                <label for="status">状态</label>
                <select id="status" name="status">
                    <option value="published"' . ($article['is_published'] ? ' selected' : '') . '>已发布</option>
                    <option value="draft"' . (!$article['is_published'] ? ' selected' : '') . '>草稿</option>
                </select>
            </div>
            <div class="form-group">
                <button type="submit" class="btn">更新</button>
                <a href="management.php" class="btn btn-secondary">取消</a>
            </div>
        </form>
    </div>';
    
    mysqli_free_result($result);
}

// 显示中药编辑表单
function showEditHerbForm($conn, $id) {
    // 获取中药数据
    $sql = "SELECT * FROM herbs WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    $herb = mysqli_fetch_assoc($result);
    
    if (!$herb) {
        echo '<p>未找到该中药</p>';
        return;
    }
    
    echo '<div class="card">
        <h2>编辑中药</h2>
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="action" value="update_herb">
            <input type="hidden" name="id" value="' . $herb['id'] . '">
            <div class="form-group">
                <label for="name">中药名</label>
                <input type="text" id="name" name="name" value="' . htmlspecialchars($herb['name']) . '" required>
            </div>
            <div class="form-group">
                <label for="alias">别名</label>
                <input type="text" id="alias" name="alias" value="' . htmlspecialchars($herb['alias']) . '">
            </div>
            <div class="form-group">
                <label for="latin">拉丁名</label>
                <input type="text" id="latin" name="latin" value="' . htmlspecialchars($herb['latin']) . '">
            </div>
            <div class="form-group">
                <label for="efficacy">功效主治</label>
                <textarea id="efficacy" name="efficacy" rows="3" required>' . htmlspecialchars($herb['efficacy']) . '</textarea>
            </div>
            <div class="form-group">
                <label for="taste">性味</label>
                <input type="text" id="taste" name="taste" value="' . htmlspecialchars($herb['taste']) . '">
            </div>
            <div class="form-group">
                <label for="channels">归经</label>
                <input type="text" id="channels" name="channels" value="' . htmlspecialchars($herb['channels']) . '">
            </div>
            <div class="form-group">
                <label for="image">图片</label>
                <input type="file" id="image" name="image">
                ' . (!empty($herb['image']) ? '<p>当前图片: <img src="' . htmlspecialchars($herb['image']) . '" style="max-width: 200px;"></p>' : '') . '
            </div>
            <div class="form-group">
                <button type="submit" class="btn">更新</button>
                <a href="management.php" class="btn btn-secondary">取消</a>
            </div>
        </form>
    </div>';
    
    mysqli_free_result($result);
}

// 处理图片上传
function handleImageUpload($file, $upload_dir) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return '';
    }
    
    // 创建上传目录
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    // 生成唯一文件名
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = date('YmdHis_') . uniqid() . '.' . $extension;
    $filepath = $upload_dir . $filename;
    
    // 移动文件
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return '/smart-tcm/backend/uploads/' . basename($upload_dir) . '/' . $filename;
    }
    
    return '';
}

// 处理表单提交和GET请求
$message = '';
$message_type = '';

// 处理GET请求（编辑和删除）
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';
    $id = $_GET['id'] ?? '';
    
    if ($action === 'delete_kepu' && $id) {
        // 删除中医科普
        $sql = "DELETE FROM articles WHERE id = $id";
        if (mysqli_query($conn, $sql)) {
            $message = '中医科普删除成功';
            $message_type = 'success';
        } else {
            $message = '删除失败: ' . mysqli_error($conn);
            $message_type = 'error';
        }
    } elseif ($action === 'delete_herb' && $id) {
        // 删除中药
        $sql = "DELETE FROM herbs WHERE id = $id";
        if (mysqli_query($conn, $sql)) {
            $message = '中药删除成功';
            $message_type = 'success';
        } else {
            $message = '删除失败: ' . mysqli_error($conn);
            $message_type = 'error';
        }
    }
}

// 处理POST请求（添加和更新）
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add_kepu') {
        // 添加中医科普
        $title = $_POST['title'] ?? '';
        $category = $_POST['category'] ?? '';
        $author = $_POST['author'] ?? '';
        $excerpt = $_POST['excerpt'] ?? '';
        $content = $_POST['content'] ?? '';
        $status = $_POST['status'] ?? 'published';
        $is_published = $status === 'published' ? 1 : 0;
        
        // 处理图片上传
        $image = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $image = handleImageUpload($_FILES['image'], dirname(__FILE__) . '/backend/uploads/kepu_images/');
        }
        
        if (empty($title) || empty($category) || empty($author)) {
            $message = '标题、分类和作者不能为空';
            $message_type = 'error';
        } else {
            $sql = "INSERT INTO articles (title, category, author, excerpt, content, image, is_published, views, created_at, updated_at) 
                    VALUES ('$title', '$category', '$author', '$excerpt', '$content', '$image', '$is_published', 0, NOW(), NOW())";
            
            if (mysqli_query($conn, $sql)) {
                $message = '中医科普添加成功';
                $message_type = 'success';
            } else {
                $message = '添加失败: ' . mysqli_error($conn);
                $message_type = 'error';
            }
        }
    } elseif ($action === 'update_kepu') {
        // 更新中医科普
        $id = $_POST['id'] ?? '';
        $title = $_POST['title'] ?? '';
        $category = $_POST['category'] ?? '';
        $author = $_POST['author'] ?? '';
        $excerpt = $_POST['excerpt'] ?? '';
        $content = $_POST['content'] ?? '';
        $status = $_POST['status'] ?? 'published';
        $is_published = $status === 'published' ? 1 : 0;
        
        if (empty($id) || empty($title) || empty($category) || empty($author)) {
            $message = '标题、分类和作者不能为空';
            $message_type = 'error';
        } else {
            // 获取当前图片
            $current_image = '';
            $sql = "SELECT image FROM articles WHERE id = $id";
            $result = mysqli_query($conn, $sql);
            if ($row = mysqli_fetch_assoc($result)) {
                $current_image = $row['image'];
            }
            mysqli_free_result($result);
            
            // 处理图片上传
            $image = $current_image;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $new_image = handleImageUpload($_FILES['image'], dirname(__FILE__) . '/backend/uploads/kepu_images/');
                if ($new_image) {
                    $image = $new_image;
                }
            }
            
            $sql = "UPDATE articles SET title='$title', category='$category', author='$author', excerpt='$excerpt', content='$content', image='$image', is_published='$is_published', updated_at=NOW() WHERE id=$id";
            
            if (mysqli_query($conn, $sql)) {
                $message = '中医科普更新成功';
                $message_type = 'success';
            } else {
                $message = '更新失败: ' . mysqli_error($conn);
                $message_type = 'error';
            }
        }
    } elseif ($action === 'add_herb') {
        // 添加中药
        $name = $_POST['name'] ?? '';
        $alias = $_POST['alias'] ?? '';
        $latin = $_POST['latin'] ?? '';
        $efficacy = $_POST['efficacy'] ?? '';
        $taste = $_POST['taste'] ?? '';
        $channels = $_POST['channels'] ?? '';
        
        // 处理图片上传
        $image = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $image = handleImageUpload($_FILES['image'], dirname(__FILE__) . '/backend/uploads/herb_images/');
        }
        
        if (empty($name) || empty($efficacy)) {
            $message = '中药名和功效不能为空';
            $message_type = 'error';
        } else {
            $sql = "INSERT INTO herbs (name, alias, latin, efficacy, taste, channels, image, created_at, updated_at) 
                    VALUES ('$name', '$alias', '$latin', '$efficacy', '$taste', '$channels', '$image', NOW(), NOW())";
            
            if (mysqli_query($conn, $sql)) {
                $message = '中药添加成功';
                $message_type = 'success';
            } else {
                $message = '添加失败: ' . mysqli_error($conn);
                $message_type = 'error';
            }
        }
    } elseif ($action === 'update_herb') {
        // 更新中药
        $id = $_POST['id'] ?? '';
        $name = $_POST['name'] ?? '';
        $alias = $_POST['alias'] ?? '';
        $latin = $_POST['latin'] ?? '';
        $efficacy = $_POST['efficacy'] ?? '';
        $taste = $_POST['taste'] ?? '';
        $channels = $_POST['channels'] ?? '';
        
        if (empty($id) || empty($name) || empty($efficacy)) {
            $message = '中药名和功效不能为空';
            $message_type = 'error';
        } else {
            // 获取当前图片
            $current_image = '';
            $sql = "SELECT image FROM herbs WHERE id = $id";
            $result = mysqli_query($conn, $sql);
            if ($row = mysqli_fetch_assoc($result)) {
                $current_image = $row['image'];
            }
            mysqli_free_result($result);
            
            // 处理图片上传
            $image = $current_image;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $new_image = handleImageUpload($_FILES['image'], dirname(__FILE__) . '/backend/uploads/herb_images/');
                if ($new_image) {
                    $image = $new_image;
                }
            }
            
            $sql = "UPDATE herbs SET name='$name', alias='$alias', latin='$latin', efficacy='$efficacy', taste='$taste', channels='$channels', image='$image', updated_at=NOW() WHERE id=$id";
            
            if (mysqli_query($conn, $sql)) {
                $message = '中药更新成功';
                $message_type = 'success';
            } else {
                $message = '更新失败: ' . mysqli_error($conn);
                $message_type = 'error';
            }
        }
    }
}

// 显示消息
if (!empty($message)) {
    echo '<div class="message ' . $message_type . '">' . htmlspecialchars($message) . '</div>';
}

// 主页面内容
echo getHeader();

// 检查是否是编辑操作
$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? '';

if ($action === 'edit_kepu' && $id) {
    // 显示中医科普编辑表单
    showEditKepuForm($conn, $id);
} elseif ($action === 'edit_herb' && $id) {
    // 显示中药编辑表单
    showEditHerbForm($conn, $id);
} else {
    // 显示正常的管理页面内容
    showManagementContent($conn);
}

echo getFooter();

// 关闭数据库连接
mysqli_close($conn);
?>