<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>智慧中医平台测试</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .test-section { margin: 20px 0; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
        .success { background-color: #d4edda; color: #155724; }
        .error { background-color: #f8d7da; color: #721c24; }
        .info { background-color: #d1ecf1; color: #0c5460; }
    </style>
</head>
<body>
    <h1>智慧中医平台测试</h1>
    
    <?php
    // 连接数据库
    $conn = mysqli_connect('localhost', 'root', 'root', 'tcm_platform', '3306');
    if (!$conn) {
        echo '<div class="test-section error">
            <h2>数据库连接失败</h2>
            <p>' . mysqli_connect_error() . '</p>
        </div>';
    } else {
        echo '<div class="test-section success">
            <h2>数据库连接成功</h2>
        </div>';
        
        // 测试中医科普查询
        echo '<div class="test-section info">
            <h2>中医科普数据测试</h2>';
        $sql = "SELECT id, title, category FROM articles LIMIT 3";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            echo '<p>查询到 ' . mysqli_num_rows($result) . ' 条中医科普数据:</p>
            <ul>';
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<li>ID: ' . $row['id'] . ' | 标题: ' . $row['title'] . ' | 分类: ' . $row['category'] . '</li>';
            }
            echo '</ul>';
        } else {
            echo '<p>暂无中医科普数据</p>';
        }
        echo '</div>';
        
        // 测试中药查询
        echo '<div class="test-section info">
            <h2>中药数据测试</h2>';
        $sql = "SELECT id, name, efficacy FROM herbs LIMIT 3";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            echo '<p>查询到 ' . mysqli_num_rows($result) . ' 条中药数据:</p>
            <ul>';
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<li>ID: ' . $row['id'] . ' | 中药名: ' . $row['name'] . ' | 功效: ' . $row['efficacy'] . '</li>';
            }
            echo '</ul>';
        } else {
            echo '<p>暂无中药数据</p>';
        }
        echo '</div>';
        
        // 测试用户查询
        echo '<div class="test-section info">
            <h2>用户数据测试</h2>';
        $sql = "SELECT id, username, email FROM user";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            echo '<p>查询到 ' . mysqli_num_rows($result) . ' 条用户数据:</p>
            <ul>';
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<li>ID: ' . $row['id'] . ' | 用户名: ' . $row['username'] . ' | 邮箱: ' . $row['email'] . '</li>';
            }
            echo '</ul>';
        } else {
            echo '<p>暂无用户数据</p>';
        }
        echo '</div>';
        
        // 关闭连接
        mysqli_close($conn);
    }
    
    // 显示文件结构
    echo '<div class="test-section info">
        <h2>文件结构</h2>
        <ul>';
    $files = [
        'index.php' => '首页',
        'login.php' => '登录页面',
        'register.php' => '注册页面',
        'logout.php' => '退出登录',
        'herbs.php' => '中药库',
        'herb_detail.php' => '中药详情',
        'kepu_detail.php' => '中医科普详情',
        'management.php' => '内容管理',
        'search.php' => '搜索页面',
        'test_browser.php' => '本测试页面'
    ];
    
    foreach ($files as $file => $desc) {
        if (file_exists($file)) {
            echo '<li><a href="' . $file . '" target="_blank">' . $file . '</a> - ' . $desc . '</li>';
        } else {
            echo '<li style="color: red;">' . $file . ' - ' . $desc . ' (文件不存在)</li>';
        }
    }
    echo '</ul>
    </div>';
    ?>
    
    <div class="test-section info">
        <h2>使用说明</h2>
        <ol>
            <li>点击上方链接测试各个页面</li>
            <li>首页：浏览中医科普内容</li>
            <li>中药库：查看中药信息</li>
            <li>登录/注册：测试用户系统</li>
            <li>内容管理：登录后可管理内容（需要先登录）</li>
            <li>搜索：测试搜索功能</li>
        </ol>
    </div>
</body>
</html>