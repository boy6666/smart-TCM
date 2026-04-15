<?php
header('Access-Control-Allow-Origin: http://localhost:5173');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
header('Content-Type: application/json');

// 处理OPTIONS请求
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// 连接数据库
$conn = new mysqli('localhost', 'root', 'root', 'tcm_platform', '3306');
if ($conn->connect_error) {
    $error = ['success' => false, 'message' => '数据库连接失败: ' . $conn->connect_error];
    header('Content-Type: application/json');
    echo json_encode($error);
    exit();
}
// 设置字符集
$conn->set_charset('utf8mb4');

// 获取action参数
$action = $_GET['action'] ?? '';
$action = $_POST['action'] ?? $action;

// 处理不同的action
if ($action == 'list') {
    // 设置JSON头
    header('Content-Type: application/json');
    
    // 获取分页和排序参数
    $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
    $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;
    $sort = isset($_GET['sort']) ? $_GET['sort'] : 'views';
    $order = isset($_GET['order']) ? $_GET['order'] : 'DESC';
    
    // 验证排序字段
    $allowed_sorts = ['id', 'views', 'created_at', 'comments'];
    if (!in_array($sort, $allowed_sorts)) {
        $sort = 'views';
    }
    
    // 验证排序方向
    $allowed_orders = ['ASC', 'DESC'];
    $order = strtoupper($order);
    if (!in_array($order, $allowed_orders)) {
        $order = 'DESC';
    }
    
    // 构建查询SQL（简化查询，直接获取数据，不使用OFFSET）
    $sql = "SELECT id, title, excerpt, category, author, views, comments, image, created_at FROM articles WHERE is_published = 1 ORDER BY $sort $order LIMIT $limit";
    $result = $conn->query($sql);
    
    // 检查查询是否成功
    if (!$result) {
        $error = [
            'success' => false, 
            'message' => '查询失败: ' . $conn->error,
            'sql' => $sql
        ];
        echo json_encode($error);
        exit;
    }
    
    // 获取文章列表
    $articles = [];
    while($row = $result->fetch_assoc()) {
        // 格式化日期
        $row['created_at'] = date('Y-m-d', strtotime($row['created_at']));
        // 确保image字段有默认值
        $row['image'] = $row['image'] ?? '';
        // 确保comments字段有默认值
        $row['comments'] = $row['comments'] ?? 0;
        // 添加到结果数组
        $articles[] = $row;
    }
    
    // 获取总记录数
    $total_sql = "SELECT COUNT(*) as total FROM articles WHERE is_published = 1";
    $total_result = $conn->query($total_sql);
    $total = $total_result->fetch_assoc()['total'];
    
    // 返回JSON结果
    $response = [
        'success' => true,
        'articles' => $articles,
        'total' => $total,
        'page' => $page,
        'limit' => $limit,
        'sort' => $sort,
        'order' => $order
    ];
    
    echo json_encode($response);
    
} else if ($action == 'delete') {
    // 简单删除文章
    $id = $_GET['id'] ?? '';
    if (empty($id)) {
        echo json_encode(['success' => false, 'message' => '缺少文章ID']);
        exit;
    }
    
    $sql = "DELETE FROM articles WHERE id = '$id'";
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => '删除成功']);
    } else {
        echo json_encode(['success' => false, 'message' => '删除失败: ' . $conn->error]);
    }
    
} else if ($action == 'update') {
    // 简单更新文章
    $id = $_POST['id'] ?? '';
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    $excerpt = $_POST['description'] ?? '';
    $category = $_POST['category'] ?? '';
    $is_published = $_POST['status'] ?? 'published';
    
    // 转换状态值
    $is_published = $is_published == 'published' ? 1 : 0;
    
    // 处理图片上传（如果有新图片）
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        // 使用绝对路径，确保目录正确
        $upload_path = dirname(__FILE__) . '/../uploads/kepu_images/';
        if(!is_dir($upload_path)) mkdir($upload_path, 0777, true);
        
        // 生成唯一文件名，避免中文问题
        $extension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        $upload_filename = date('YmdHis_') . uniqid() . '.' . $extension;
        
        // 直接使用原始文件名，不进行编码转换
        $file_path = $upload_path . $upload_filename;
        
        if(move_uploaded_file($_FILES['image']['tmp_name'], $file_path)) {
            // 存储相对路径，前端可以直接访问
            $image = '/smart-tcm/backend/uploads/kepu_images/' . $upload_filename;
        } else {
            echo json_encode(['success' => false, 'message' => '图片上传失败: ' . error_get_last()['message']]);
            exit;
        }
    }
    
    // 构建更新SQL，移除不存在的source列
    $sql = "UPDATE articles SET title='$title', content='$content', excerpt='$excerpt', category='$category', is_published='$is_published'";
    if (!empty($image)) {
        $sql .= ", image='$image'";
    }
    $sql .= " WHERE id='$id'";
    
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => '更新成功']);
    } else {
        echo json_encode(['success' => false, 'message' => '更新失败: ' . $conn->error]);
    }
    
} else if ($action == 'add') {
    // 简单添加文章
    $title = $_POST['title'] ?? '';
    $is_published = $_POST['status'] ?? 'published';
    $category = $_POST['category'] ?? '';
    $author = $_POST['author'] ?? '管理员';
    $excerpt = $_POST['description'] ?? '';
    $content = $_POST['content'] ?? '';
    $views = rand(100, 1000);
    $image = '';
    
    // 处理图片上传
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        // 获取文件信息
        $file_name = $_FILES['image']['name'];
        $file_tmp = $_FILES['image']['tmp_name'];

        // 创建上传目录
        $upload_dir = dirname(__FILE__) . '/../uploads/kepu_images/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // 生成新文件名
        $new_file_name = date('YmdHis') . '_' . $file_name;
        $upload_path = $upload_dir . $new_file_name;

        // 移动文件
        if (move_uploaded_file($file_tmp, $upload_path)) {
            $image = '/smart-tcm/backend/uploads/kepu_images/' . $new_file_name;
        }
    }
    
    // 转换状态值
    $is_published = $is_published == 'published' ? 1 : 0;
    
    // 插入数据库
    $sql = "INSERT INTO articles (title, excerpt, content, category, author, views, image, is_published)
            VALUES ('$title', '$excerpt', '$content', '$category', '$author', '$views', '$image', '$is_published')";
    
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => '插入成功', 'id' => $conn->insert_id]);
    } else {
        echo json_encode(['success' => false, 'message' => '插入失败: ' . $conn->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => '无效的操作']);
}

// 关闭数据库连接
$conn->close();
?>