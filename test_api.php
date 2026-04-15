<?php
// 测试API请求
$url = 'http://localhost/smart-tcm/backend/api/kepu.php?action=list&limit=6&sort=views&order=DESC';

// 使用file_get_contents测试
$options = [
    'http' => [
        'method' => 'GET',
        'header' => 'Content-Type: application/json\r\n',
        'timeout' => 10
    ]
];

$context = stream_context_create($options);
$response = file_get_contents($url, false, $context);

if ($response === false) {
    echo "API请求失败: " . error_get_last()['message'];
} else {
    echo "API响应状态: 成功\n";
    echo "API响应内容: " . $response;
    
    // 尝试解析JSON
    $data = json_decode($response, true);
    if (json_last_error() === JSON_ERROR_NONE) {
        echo "\nJSON解析成功: " . json_encode($data, JSON_PRETTY_PRINT);
    } else {
        echo "\nJSON解析失败: " . json_last_error_msg();
    }
}

// 测试中药API
$herb_url = 'http://localhost/smart-tcm/backend/api/herbs.php?action=listhot&limit=4';
$herb_response = file_get_contents($herb_url, false, $context);

echo "\n\n中药API响应: " . $herb_response;
