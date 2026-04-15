<?php
// 检查数据库中是否有文章数据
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

// 设置字符集
$conn->set_charset("utf8mb4");

echo "数据库连接成功！<br><br>";

// 查看articles表的结构
echo "articles表结构：<br>";
$table_info = $conn->query("DESCRIBE articles");
if ($table_info) {
    echo "<table border='1' cellspacing='0' cellpadding='5'>";
    echo "<tr><th>字段名</th><th>类型</th><th>是否为空</th><th>键</th><th>默认值</th><th>额外信息</th></tr>";
    while ($row = $table_info->fetch_assoc()) {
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
}

// 查看articles表中的数据
echo "articles表中的数据（前10条）：<br>";
$articles = $conn->query("SELECT id, title, category, author, views, is_published, created_at FROM articles ORDER BY id DESC LIMIT 10");
if ($articles->num_rows > 0) {
    echo "<table border='1' cellspacing='0' cellpadding='5'>";
    echo "<tr><th>ID</th><th>标题</th><th>分类</th><th>作者</th><th>浏览量</th><th>是否发布</th><th>创建时间</th></tr>";
    while ($row = $articles->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['title']}</td>";
        echo "<td>{$row['category']}</td>";
        echo "<td>{$row['author']}</td>";
        echo "<td>{$row['views']}</td>";
        echo "<td>" . ($row['is_published'] ? '是' : '否') . "</td>";
        echo "<td>{$row['created_at']}</td>";
        echo "</tr>";
    }
    echo "</table><br><br>";
} else {
    echo "没有找到文章数据！<br><br>";
}

// 测试JSON返回格式
echo "测试JSON返回格式：<br>";
header('Content-Type: application/json');
$test_data = [
    "success" => true,
    "articles" => [
        [
            "id" => 1,
            "title" => "测试文章1",
            "excerpt" => "这是测试文章1的摘要",
            "category" => "测试分类",
            "author" => "测试作者",
            "views" => 1234,
            "comments" => 56,
            "image" => "",
            "created_at" => "2025-01-01"
        ],
        [
            "id" => 2,
            "title" => "测试文章2",
            "excerpt" => "这是测试文章2的摘要",
            "category" => "测试分类",
            "author" => "测试作者",
            "views" => 5678,
            "comments" => 90,
            "image" => "",
            "created_at" => "2025-01-02"
        ]
    ],
    "total" => 2,
    "page" => 1,
    "limit" => 6
];
echo json_encode($test_data);

$conn->close();
