<?php
// 使用file_get_contents测试API
$url = 'http://localhost/smart-tcm/backend/api/kepu.php?action=list&limit=6&sort=views&order=DESC';

// 设置请求上下文
$options = [
    'http' => [
        'method' => 'GET',
        'header' => 'Content-Type: application/json\r\nAccept: application/json\r\n',
        'timeout' => 10
    ]
];

$context = stream_context_create($options);
$response = file_get_contents($url, false, $context);

if ($response === false) {
    echo "