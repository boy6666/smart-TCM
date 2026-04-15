<?php
// 测试数据库连接和表结构
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "tcm_platform";
$port = 3306;

// 创建连接
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// 检查连接
if ($conn->connect_error) {
    die("连接失败: " . $conn->connect_error);
}

echo "数据库连接成功！<br><br>";

// 检查articles表是否存在
$check_articles_table = "SHOW TABLES LIKE 'articles'";
$articles_result = $conn->query($check_articles_table);

if ($articles_result->num_rows > 0) {
    echo "articles表存在！<br><br>";
    
    // 查看articles表结构
    $articles_structure = "DESCRIBE articles";
    $articles_struct_result = $conn->query($articles_structure);
    
    echo "articles表结构：<br>";
    echo "<table border='1' cellspacing='0' cellpadding='5'>";
    echo "<tr><th>字段名</th><th>类型</th><th>是否为空</th><th>键</th><th>默认值</th><th>额外信息</th></tr>";
    while ($row = $articles_struct_result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['Field']}</td>";
        echo "<td>{$row['Type']}</td>";
        echo "<td>{$row['Null']}</td>";
        echo "<td>{$row['Key']}</td>";
        echo "<td>{$row['Default']}</td>";
        echo "<td>{$row['Extra']}</td>";
        echo "</tr>";
    }
    echo "</table><br><br>";
    
    // 查询articles表中的数据
    $articles_query = "SELECT id, title, views, is_published, created_at FROM articles ORDER BY views DESC LIMIT 6";
    $articles_data_result = $conn->query($articles_query);
    
    echo "articles表中的数据（浏览量前6）：<br>";
    echo "<table border='1' cellspacing='0' cellpadding='5'>";
    echo "<tr><th>ID</th><th>标题</th><th>浏览量</th><th>是否发布</th><th>创建时间</th></tr>";
    while ($row = $articles_data_result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['title']}</td>";
        echo "<td>{$row['views']}</td>";
        echo "<td>" . ($row['is_published'] ? '是' : '否') . "</td>";
        echo "<td>{$row['created_at']}</td>";
        echo "</tr>";
    }
    echo "</table><br><br>";
} else {
    echo "articles表不存在！<br><br>";
}

// 检查herbs表是否存在
$check_herbs_table = "SHOW TABLES LIKE 'herbs'";
$herbs_result = $conn->query($check_herbs_table);

if ($herbs_result->num_rows > 0) {
    echo "herbs表存在！<br><br>";
    
    // 查询herbs表中的数据
    $herbs_query = "SELECT id, name, popularity FROM herbs ORDER BY popularity DESC LIMIT 4";
    $herbs_data_result = $conn->query($herbs_query);
    
    echo "herbs表中的数据（热度前4）：<br>";
    echo "<table border='1' cellspacing='0' cellpadding='5'>";
    echo "<tr><th>ID</th><th>名称</th><th>热度</th></tr>";
    while ($row = $herbs_data_result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['name']}</td>";
        echo "<td>{$row['popularity']}</td>";
        echo "</tr>";
    }
    echo "</table><br><br>";
} else {
    echo "herbs表不存在！<br><br>";
}

$conn->close();
