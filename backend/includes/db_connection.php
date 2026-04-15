<?php
// 创建连接
function getDbConnection() {
    static $conn = null;
    if ($conn === null) {
        $conn = new mysqli('localhost', 'root', 'root', 'tcm_platform', '3306');
        if ($conn->connect_error) {
            die("连接失败: " . $conn->connect_error);
        }
        $conn->set_charset('utf8mb4');
    }
    return $conn;
}
