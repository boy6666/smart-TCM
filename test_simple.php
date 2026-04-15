<?php
// 简单的测试脚本，验证数据库连接和基本功能

// 连接数据库
$conn = mysqli_connect('localhost', 'root', 'root', 'tcm_platform', '3306');
if (!$conn) {
    die("数据库连接失败: " . mysqli_connect_error());
}

echo "数据库连接成功<br>";

// 测试查询中医科普数据
echo "<h3>中医科普数据测试</h3>";
$sql = "SELECT id, title, category FROM articles LIMIT 5";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    echo "查询到 " . mysqli_num_rows($result) . " 条中医科普数据:<br>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "ID: " . $row['id'] . " | 标题: " . $row['title'] . " | 分类: " . $row['category'] . "<br>";
    }
} else {
    echo "暂无中医科普数据<br>";
}

// 测试查询中药数据
echo "<h3>中药数据测试</h3>";
$sql = "SELECT id, name, efficacy FROM herbs LIMIT 5";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    echo "查询到 " . mysqli_num_rows($result) . " 条中药数据:<br>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "ID: " . $row['id'] . " | 中药名: " . $row['name'] . " | 功效: " . $row['efficacy'] . "<br>";
    }
} else {
    echo "暂无中药数据<br>";
}

// 测试查询用户数据
echo "<h3>用户数据测试</h3>";
$sql = "SELECT id, username, email FROM user";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    echo "查询到 " . mysqli_num_rows($result) . " 条用户数据:<br>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "ID: " . $row['id'] . " | 用户名: " . $row['username'] . " | 邮箱: " . $row['email'] . "<br>";
    }
} else {
    echo "暂无用户数据<br>";
}

// 关闭数据库连接
mysqli_close($conn);

echo "<br>测试完成";
?>