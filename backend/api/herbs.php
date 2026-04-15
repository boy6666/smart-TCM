<?php
// 允许所有来源的跨域请求
header('Access-Control-Allow-Origin: *');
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
    echo json_encode(['success' => false, 'message' => '数据库连接失败: ' . $conn->connect_error]);
    exit();
}
// 设置字符集
$conn->set_charset('utf8mb4');

// 获取action参数
$action = $_GET['action'] ?? '';
$action = $_POST['action'] ?? $action;

// 处理不同的action
if ($action == 'list') {
    // 获取分页和排序参数
    $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
    $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;
    $sort = isset($_GET['sort']) ? $_GET['sort'] : 'id';
    $order = isset($_GET['order']) ? $_GET['order'] : 'DESC';
    
    // 验证排序字段
    $allowed_sorts = ['id', 'popularity', 'name', 'created_at'];
    if (!in_array($sort, $allowed_sorts)) {
        $sort = 'id';
    }
    
    // 验证排序方向
    $allowed_orders = ['ASC', 'DESC'];
    $order = strtoupper($order);
    if (!in_array($order, $allowed_orders)) {
        $order = 'DESC';
    }
    
    // 计算偏移量
    $offset = ($page - 1) * $limit;
    
    // 设置JSON头
    header('Content-Type: application/json');
    
    // 构建查询SQL
    $sql = "SELECT id, name, latin, alias, efficacy, taste, channels, usage_dosage, contraindications, image, popularity, created_at FROM herbs ORDER BY $sort $order LIMIT $limit";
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
    
    // 获取中药列表
    $herbs = [];
    while($row = $result->fetch_assoc()) {
        $herbs[] = $row;
    }
    
    // 获取总记录数
    $total_sql = "SELECT COUNT(*) as total FROM herbs";
    $total_result = $conn->query($total_sql);
    $total = $total_result->fetch_assoc()['total'];
    
    // 返回JSON结果
    $response = [
        'success' => true,
        'herbs' => $herbs,
        'total' => $total,
        'page' => $page,
        'limit' => $limit,
        'sort' => $sort,
        'order' => $order
    ];
    
    echo json_encode($response);
    
} else if ($action == 'listhot') {
    // 设置JSON头
    header('Content-Type: application/json');
    
    // 获取热度高的草药
    $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 4;
    $sql = "SELECT id, name, latin, alias, efficacy, taste, channels, image, popularity FROM herbs ORDER BY popularity DESC LIMIT $limit";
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
    
    // 获取中药列表
    $herbs = [];
    while($row = $result->fetch_assoc()) {
        $herbs[] = $row;
    }
    
    // 返回JSON结果
    $response = [
        'success' => true,
        'herbs' => $herbs
    ];
    
    echo json_encode($response);
    
} else if ($action == 'delete') {
    // 简单删除草药
    $id = $_GET['id'] ?? '';
    if (empty($id)) {
        echo json_encode(['success' => false, 'message' => '缺少草药ID']);
        exit;
    }
    
    $sql = "DELETE FROM herbs WHERE id = '$id'";
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => '删除成功']);
    } else {
        echo json_encode(['success' => false, 'message' => '删除失败: ' . $conn->error]);
    }
    
} else if ($action == 'update') {
    // 简单更新草药
    $id = $_POST['id'] ?? '';
    $name = $_POST['name'] ?? '';
    $latin = $_POST['latin'] ?? '';
    $alias = $_POST['alias'] ?? '';
    $efficacy = $_POST['efficacy'] ?? '';
    $taste = $_POST['taste'] ?? '';
    $channels = $_POST['channels'] ?? '';
    $usage_dosage = $_POST['usage_dosage'] ?? '';
    $contraindications = $_POST['contraindications'] ?? '';
    $popularity = $_POST['popularity'] ?? 0;
    
    // 处理图片上传
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        // 使用绝对路径，确保目录正确
        $upload_dir = dirname(__FILE__) . '/../uploads/herb_images/';
        if(!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        
        // 生成唯一文件名
        $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $file_name = uniqid() . '_' . date('YmdHis') . '.' . $extension;
        $file_path = $upload_dir . $file_name;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $file_path)) {
            // 存储相对路径，前端可以直接访问
            $image = '/smart-tcm/backend/uploads/herb_images/' . $file_name;
        }
    }
    
    // 构建更新SQL
    $sql = "UPDATE herbs SET name='$name', latin='$latin', alias='$alias', efficacy='$efficacy', taste='$taste', channels='$channels', usage_dosage='$usage_dosage', contraindications='$contraindications', popularity='$popularity'";
    if (!empty($image)) {
        $sql .= ", image='$image'";
    }
    $sql .= " WHERE id='$id'";
    
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => '更新成功']);
    } else {
        echo json_encode(['success' => false, 'message' => '更新失败: ' . $conn->error]);
    }
    
} else {
    // 简单添加草药
    $name = $_POST['name'] ?? '';
    $latin = $_POST['latin'] ?? '';
    $alias = $_POST['alias'] ?? '';
    $efficacy = $_POST['efficacy'] ?? '';
    $taste = $_POST['taste'] ?? '';
    $channel = $_POST['channels'] ?? '';
    $usage_dosage = $_POST['usage_dosage'] ?? '';
    $contraindications = $_POST['contraindications'] ?? '';
    $popularity = $_POST['popularity'] ?? rand(0, 100);
    $image = '';

    // 处理图片上传
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        // 使用绝对路径，确保目录正确
        $upload_dir = dirname(__FILE__) . '/../uploads/herb_images/';
        if(!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        
        // 生成唯一文件名
        $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $file_name = uniqid() . '_' . date('YmdHis') . '.' . $extension;
        $file_path = $upload_dir . $file_name;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $file_path)) {
            // 存储相对路径，前端可以直接访问
            $image = '/smart-tcm/backend/uploads/herb_images/' . $file_name;
        }
    }

    // 插入数据库
    $sql = "INSERT INTO herbs (name, latin, alias, efficacy, taste, channels, usage_dosage, contraindications, image, popularity)
            VALUES ('$name', '$latin', '$alias', '$efficacy', '$taste', '$channel', '$usage_dosage', '$contraindications', '$image', '$popularity')";

    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => '插入成功', 'id' => $conn->insert_id]);
    } else {
        echo json_encode(['success' => false, 'message' => '插入失败: ' . $conn->error]);
    }
}

$conn->close();
