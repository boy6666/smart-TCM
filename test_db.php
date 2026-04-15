<?php
// 简单的数据库连接测试，输出结果到文件

// 连接数据库
$conn = mysqli_connect('localhost', 'root', 'root', 'tcm_platform', '3306');
if (!$conn) {
    file_put_contents('test_result.txt', "数据库连接失败: " . mysqli_connect_error());
    exit(1);
}

// 测试查询
$results = "数据库连接成功\n\n";

// 查询中医科普
$results .= "=== 中医科普数据 ===\n";
$sql = "SELECT id, title, category FROM articles LIMIT 3";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $results .= "ID: {$row['id']} | 标题: {$row['title']} | 分类: {$row['category']}\n";
    }
} else {
    $results .= "暂无中医科普数据\n";
}

// 查询中药
$results .= "\n=== 中药数据 ===\n";
$sql = "SELECT id, name, efficacy FROM herbs LIMIT 3";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $results .= "ID: {$row['id']} | 中药名: {$row['name']} | 功效: {$row['efficacy']}\n";
    }
} else {
    $results .= "暂无中药数据\n";
}

// 查询用户
$results .= "\n=== 用户数据 ===\n";
$sql = "SELECT id, username, email FROM user";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $results .= "ID: {$row['id']} | 用户名: {$row['username']} | 邮箱: {$row['email']}\n";
    }
} else {
    $results .= "暂无用户数据\n";
}

// 关闭连接
mysqli_close($conn);

// 输出结果到文件
file_put_contents('test_result.txt', $results);
echo "测试完成，结果已输出到 test_result.txt 文件\n";
?>