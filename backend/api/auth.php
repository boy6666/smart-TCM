<?php
header('Access-Control-Allow-Origin: http://localhost:5173');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
header('Content-Type: application/json');


if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once dirname(__FILE__) . '/../includes/config.php';
require_once dirname(__FILE__) . '/../includes/auth.php';

$action = $_GET['action'] ?? '';
$action = $_POST['action'] ?? $action;

if ($action == 'login') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        echo json_encode(['success' => false, 'message' => '用户名和密码不能为空', 'status' => 400]);
        exit;
    }
    
    $result = loginUser($username, $password);
    http_response_code($result['status']);
    echo json_encode($result);
} else if ($action == 'register') {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';
    
    if (empty($username) || empty($email) || empty($password)) {
        echo json_encode(['success' => false, 'message' => '用户名、邮箱和密码不能为空', 'status' => 400]);
        exit;
    }
    
    if ($password !== $confirmPassword) {
        echo json_encode(['success' => false, 'message' => '两次密码输入不一致', 'status' => 400]);
        exit;
    }
    
    if (strlen($password) < 6 || strlen($password) > 8) {
        echo json_encode(['success' => false, 'message' => '密码长度必须在6-8位之间', 'status' => 400]);
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => '邮箱格式不正确', 'status' => 400]);
        exit;
    }
    
    $result = registerUser($username, $email, $password);
    http_response_code($result['status']);
    echo json_encode($result);
} else if ($action == 'logout') {
    $result = logout();
    http_response_code($result['status']);
    echo json_encode($result);
} else if ($action == 'check') {
    $result = checkAuth();
    http_response_code($result['status']);
    echo json_encode($result);
} else if ($action == 'info') {
    $result = getUserInfo();
    http_response_code($result['status']);
    echo json_encode($result);
} else {
    echo json_encode(['success' => false, 'message' => '无效的请求', 'status' => 400]);
}
