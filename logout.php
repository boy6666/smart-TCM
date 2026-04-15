<?php
// 简单的退出登录页面
 session_start();

// 清除会话变量
$_SESSION = array();

// 如果是使用基于cookie的会话，也清除cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 销毁会话
 session_destroy();

// 跳转到首页
header('Location: index.php');
exit();
?>