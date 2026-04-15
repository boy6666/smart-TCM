# 智慧中医平台 - 简化版

这是一个简化版的智慧中医平台，使用简单的PHP、HTML表单和MySQL数据库实现。

## 功能特点

1. **首页**：显示中医科普内容列表，支持搜索
2. **中医科普详情页**：登录后可查看完整内容
3. **中药库**：显示中药列表，支持搜索
4. **中药详情页**：查看中药详细信息
5. **用户登录/注册**：简单的表单验证
6. **内容管理**：登录后可管理中医科普和中药信息

## 技术栈

- PHP 7+
- MySQL 5.7+
- HTML 5
- CSS 3

## 安装说明

1. 确保已安装 PHP 7+ 和 MySQL 5.7+
2. 导入数据库 `tcm_platform`
3. 配置数据库连接（在每个PHP文件中修改数据库连接参数）
4. 在项目根目录运行 `php -S localhost:8000`
5. 访问 `http://localhost:8000` 即可使用

## 文件结构

```
├── index.php          # 首页
├── login.php          # 登录页面
├── register.php       # 注册页面
├── logout.php         # 退出登录
├── herbs.php          # 中药库
├── herb_detail.php    # 中药详情
├── kepu_detail.php    # 中医科普详情
├── management.php     # 内容管理
├── search.php         # 搜索页面
├── test_simple.php    # 简单测试脚本
└── README_SIMPLE.md   # 本说明文件
```

## 使用说明

1. **浏览中医科普**：直接访问首页即可浏览
2. **查看详情**：点击中医科普标题进入详情页，登录后可查看完整内容
3. **搜索**：在首页或搜索页面输入关键词搜索中医科普或中药
4. **中药库**：点击导航栏的"中药库"查看中药列表
5. **登录/注册**：点击右上角的"登录"或"注册"按钮
6. **内容管理**：登录后点击"内容管理"可添加、编辑、删除内容

## 注意事项

1. 本版本使用简单的SQL查询，未使用预处理语句，仅适用于学习和演示
2. 密码存储为明文，实际生产环境应使用密码哈希
3. 未实现完整的权限管理
4. 仅支持基本的CRUD操作

## 数据库表结构

### articles (中医科普表)
- id: 主键
- title: 标题
- excerpt: 摘要
- content: 内容
- category: 分类
- author: 作者
- image: 图片
- views: 浏览量
- comments: 评论数
- is_published: 是否发布
- created_at: 创建时间
- updated_at: 更新时间

### herbs (中药表)
- id: 主键
- name: 中药名
- latin: 拉丁名
- alias: 别名
- efficacy: 功效
- taste: 性味
- channels: 归经
- usage_dosage: 用法用量
- contraindications: 禁忌
- image: 图片
- popularity: 热门度
- created_at: 创建时间
- updated_at: 更新时间

### user (用户表)
- id: 主键
- username: 用户名
- email: 邮箱
- password: 密码
- avatar: 头像
- created_at: 创建时间
- updated_at: 更新时间

## 开发说明

1. 所有页面使用相同的头部和底部结构
2. 使用PHP会话管理用户登录状态
3. 表单提交使用POST方法，页面跳转使用GET方法
4. 数据验证在服务器端进行
5. 输出内容使用htmlspecialchars()防止XSS攻击

## 测试

运行 `php test_simple.php` 可测试数据库连接和基本功能
