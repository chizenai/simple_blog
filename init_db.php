<?php
// 包含数据库配置
require_once 'db_config.php';

// 连接数据库
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);

// 检查连接
if ($conn->connect_error) {
    die("数据库连接失败: " . $conn->connect_error);
}

// 创建数据库
$sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
if (!$conn->query($sql)) {
    echo "创建数据库失败: " . $conn->error;
}

// 选择数据库
$conn->select_db(DB_NAME);

// 创建文章表
$sql = "CREATE TABLE IF NOT EXISTS articles (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql)) {
    echo "文章表创建成功\n";
} else {
    echo "创建文章表失败: " . $conn->error . "\n";
}

// 插入示例数据
$sampleArticles = [
    [
        'title' => '我的第一篇博客',
        'content' => '这是我使用Vue+PHP创建的博客系统的第一篇文章。欢迎来到我的博客！'
    ],
    [
        'title' => '博客系统介绍',
        'content' => '这个博客系统支持基本的增删改查功能，使用Vue.js作为前端框架，PHP作为后端。'
    ]
];

// 检查是否已存在数据
$checkSql = "SELECT COUNT(*) as count FROM articles";
$result = $conn->query($checkSql);
$row = $result->fetch_assoc();

if ($row['count'] == 0) {
    // 插入示例数据
    foreach ($sampleArticles as $article) {
        $title = $conn->real_escape_string($article['title']);
        $content = $conn->real_escape_string($article['content']);
        $insertSql = "INSERT INTO articles (title, content) VALUES ('$title', '$content')";
        
        if ($conn->query($insertSql)) {
            echo "插入示例文章: {$article['title']}\n";
        } else {
            echo "插入示例文章失败: " . $conn->error . "\n";
        }
    }
}

// 关闭连接
$conn->close();

echo "数据库初始化完成！";
?>