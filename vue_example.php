<?php
// 简单的PHP逻辑，获取数据并处理表单提交
session_start();

// 数据库连接
$conn = mysqli_connect('localhost', 'root', 'root', 'tcm_platform', '3306');
if (!$conn) {
    die("数据库连接失败: " . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8mb4');

// 初始化变量
$message = '';
$message_type = '';
$articles = [];
$herbs = [];

// 获取中医科普列表
$sql = "SELECT id, title, category, author, excerpt FROM articles ORDER BY created_at DESC LIMIT 10";
$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result)) {
    $articles[] = $row;
}
mysqli_free_result($result);

// 获取中药列表
$sql = "SELECT id, name, efficacy FROM herbs ORDER BY name LIMIT 10";
$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result)) {
    $herbs[] = $row;
}
mysqli_free_result($result);

// 处理表单提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add_kepu') {
        // 添加中医科普
        $title = $_POST['title'] ?? '';
        $category = $_POST['category'] ?? '';
        $author = $_POST['author'] ?? '';
        $excerpt = $_POST['excerpt'] ?? '';
        
        if (!empty($title) && !empty($category) && !empty($author)) {
            $sql = "INSERT INTO articles (title, category, author, excerpt, created_at, updated_at, views) 
                    VALUES ('$title', '$category', '$author', '$excerpt', NOW(), NOW(), 0)";
            if (mysqli_query($conn, $sql)) {
                $message = '中医科普添加成功';
                $message_type = 'success';
                // 刷新页面以显示新内容
                header('Location: vue_example.php');
                exit;
            } else {
                $message = '添加失败: ' . mysqli_error($conn);
                $message_type = 'error';
            }
        } else {
            $message = '标题、分类和作者不能为空';
            $message_type = 'error';
        }
    }
}

// 处理删除操作
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';
    $id = $_GET['id'] ?? '';
    
    if ($action === 'delete_kepu' && $id) {
        $sql = "DELETE FROM articles WHERE id = $id";
        if (mysqli_query($conn, $sql)) {
            $message = '中医科普删除成功';
            $message_type = 'success';
            // 刷新页面以显示更新后的内容
            header('Location: vue_example.php');
            exit;
        } else {
            $message = '删除失败: ' . mysqli_error($conn);
            $message_type = 'error';
        }
    }
}

// 关闭数据库连接
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vue + PHP 示例</title>
    <!-- 引入Vue 3 -->
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .card { border: 1px solid #ddd; padding: 20px; margin: 10px 0; border-radius: 5px; }
        .btn { background-color: #4CAF50; color: white; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn:hover { background-color: #45a049; }
        .btn-danger { background-color: #f44336; }
        .btn-danger:hover { background-color: #da190b; }
        table { border-collapse: collapse; width: 100%; margin: 20px 0; }
        th, td { text-align: left; padding: 8px; border-bottom: 1px solid #ddd; }
        tr:hover { background-color: #f5f5f5; }
        .form-group { margin: 15px 0; }
        .form-group label { display: block; margin-bottom: 5px; }
        .form-group input, .form-group textarea { width: 100%; padding: 8px; box-sizing: border-box; }
        .message { padding: 10px; margin: 10px 0; border-radius: 4px; }
        .success { background-color: #4CAF50; color: white; }
        .error { background-color: #f44336; color: white; }
    </style>
</head>
<body>
    <h1>Vue + PHP 示例</h1>
    <p>这是一个在传统PHP页面中嵌入Vue组件的示例，所有数据通过PHP直接传递，不使用JSON API。</p>

    <!-- 显示PHP传递的消息 -->
    <?php if (!empty($message)): ?>
        <div class="message <?php echo $message_type; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <!-- Vue 应用挂载点 -->
    <div id="app">
        <!-- Vue 组件 -->
        <kepu-management
            :initial-articles="<?php echo json_encode($articles); ?>"
            :initial-herbs="<?php echo json_encode($herbs); ?>"
        ></kepu-management>
    </div>

    <script>
        // Vue 组件
        const KepuManagement = {
            props: ['initialArticles', 'initialHerbs'],
            data() {
                return {
                    articles: this.initialArticles,
                    herbs: this.initialHerbs,
                    activeTab: 'kepuList',
                    newArticle: {
                        title: '',
                        category: '',
                        author: '',
                        excerpt: ''
                    }
                }
            },
            methods: {
                openTab(tabName) {
                    this.activeTab = tabName;
                },
                // 直接提交表单到PHP
                submitForm(event) {
                    // Vue 只是处理前端交互，实际提交还是传统表单
                    event.target.submit();
                },
                // 确认删除
                confirmDelete(url) {
                    if (confirm('确定要删除吗？')) {
                        window.location.href = url;
                    }
                }
            },
            template: `
                <div>
                    <!-- 标签页导航 -->
                    <div class="tab">
                        <button 
                            v-for="tab in ['kepuList', 'herbList', 'addKepu']" 
                            :key="tab"
                            @click="openTab(tab)"
                            :class="['tablinks', { active: activeTab === tab }]"
                        >
                            {{ tab === 'kepuList' ? '中医科普列表' : tab === 'herbList' ? '中药列表' : '添加中医科普' }}
                        </button>
                    </div>

                    <!-- 中医科普列表 -->
                    <div v-if="activeTab === 'kepuList'" class="tabcontent">
                        <h3>中医科普列表</h3>
                        <table>
                            <tr>
                                <th>标题</th>
                                <th>分类</th>
                                <th>作者</th>
                                <th>操作</th>
                            </tr>
                            <tr v-for="article in articles" :key="article.id">
                                <td>{{ article.title }}</td>
                                <td>{{ article.category }}</td>
                                <td>{{ article.author }}</td>
                                <td>
                                    <a :href="'vue_example.php?action=edit_kepu&id=' + article.id" class="btn">编辑</a>
                                    <button @click="confirmDelete('vue_example.php?action=delete_kepu&id=' + article.id)" class="btn btn-danger">删除</button>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <!-- 中药列表 -->
                    <div v-if="activeTab === 'herbList'" class="tabcontent">
                        <h3>中药列表</h3>
                        <table>
                            <tr>
                                <th>名称</th>
                                <th>功效</th>
                                <th>操作</th>
                            </tr>
                            <tr v-for="herb in herbs" :key="herb.id">
                                <td>{{ herb.name }}</td>
                                <td>{{ herb.efficacy }}</td>
                                <td>
                                    <a :href="'vue_example.php?action=edit_herb&id=' + herb.id" class="btn">编辑</a>
                                    <button @click="confirmDelete('vue_example.php?action=delete_herb&id=' + herb.id)" class="btn btn-danger">删除</button>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <!-- 添加中医科普 -->
                    <div v-if="activeTab === 'addKepu'" class="tabcontent">
                        <h3>添加中医科普</h3>
                        <form method="POST" action="" @submit="submitForm">
                            <input type="hidden" name="action" value="add_kepu">
                            <div class="form-group">
                                <label for="title">标题</label>
                                <input type="text" id="title" name="title" v-model="newArticle.title" required>
                            </div>
                            <div class="form-group">
                                <label for="category">分类</label>
                                <input type="text" id="category" name="category" v-model="newArticle.category" required>
                            </div>
                            <div class="form-group">
                                <label for="author">作者</label>
                                <input type="text" id="author" name="author" v-model="newArticle.author" required>
                            </div>
                            <div class="form-group">
                                <label for="excerpt">简介</label>
                                <textarea id="excerpt" name="excerpt" v-model="newArticle.excerpt" rows="3"></textarea>
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn">添加</button>
                            </div>
                        </form>
                    </div>
                </div>
            `
        };

        // 创建 Vue 应用
        const app = Vue.createApp({
            components: {
                'kepu-management': KepuManagement
            }
        });

        // 挂载应用
        app.mount('#app');
    </script>
</body>
</html>
