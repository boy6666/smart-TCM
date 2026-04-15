<?php
// backend/includes/config.php
// 基于你的成功配置

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'root');      // 注意：这里是 'root' 不是空！
define('DB_NAME', 'tcm_platform');
define('DB_PORT', 3306);        // 数字，不是字符串
define('DB_CHARSET', 'utf8mb4');

// 环境设置
define('ENVIRONMENT', 'development');

// 错误报告（开发模式）
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 项目路径
define('ROOT_PATH', dirname(__DIR__, 2)); // smart-tcm-platform/
define('BACKEND_PATH', ROOT_PATH . '/backend');
define('INCLUDES_PATH', BACKEND_PATH . '/includes');

// URL设置（根据你的实际访问地址调整）
define('BASE_URL', 'http://localhost');
// 如果你是通过 http://localhost/smart-tcm-platform 访问
define('PROJECT_PATH', '/smart-tcm-platform'); // 调整这个！

// API配置
define('API_BASE_URL', BASE_URL . PROJECT_PATH . '/api');

// JWT配置
define('JWT_SECRET', 'tcm_course_design_secret');
define('JWT_EXPIRE', 86400); // 24小时

// 文件上传
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB

// 分页
define('ITEMS_PER_PAGE', 10);

// 完成标记
define('CONFIG_LOADED', true);

echo "✅ 配置文件已加载 (phpStudy环境)<br>";
echo "数据库: " . DB_NAME . "<br>";
echo "用户名: " . DB_USER . "<br>";
?>