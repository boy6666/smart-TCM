<?php
// 简单的API测试脚本
$url = 'http://localhost/smart-tcm/backend/api/kepu.php?action=list&limit=6&sort=views&order=DESC';

// 使用curl测试
$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 10,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Accept: application/json'
    ]
]);

$response = curl_exec($curl);
$http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
curl_close($curl);

echo "HTTP状态码: $http_code\n";
echo "响应内容: $response\n";

// 解析JSON
$data = json_decode($response, true);
if (json_last_error() === JSON_ERROR_NONE) {
    echo "\nJSON解析成功: " . json_encode($data, JSON_PRETTY_PRINT);
} else {
    echo "\nJSON解析失败: " . json_last_error_msg();
}
