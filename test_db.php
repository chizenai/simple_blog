<?php
// 测试数据库连接
require_once 'db_config.php';

// 设置响应头
header('Content-Type: text/html; charset=utf-8');

// 连接数据库
echo '<h2>博客系统环境测试</h2>';
echo '<p>正在测试数据库连接...</p>';

try {
    $conn = getDbConnection();
    
    if ($conn) {
        echo '<p style="color: green;">数据库连接成功！</p>';
        
        // 检查数据库是否已初始化
        $sql = "SHOW TABLES LIKE 'articles'";
        $result = $conn->query($sql);
        
        if ($result->num_rows > 0) {
            echo '<p style="color: green;">数据库表已存在，系统已初始化。</p>';
            
            // 查询文章数量
            $sql = "SELECT COUNT(*) as count FROM articles";
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();
            
            echo '<p>当前共有 ' . $row['count'] . ' 篇文章。</p>';
        } else {
            echo '<p style="color: red;">数据库表不存在，请访问 <a href="init_db.php" target="_blank">init_db.php</a> 初始化数据库。</p>';
        }
        
        // 关闭连接
        $conn->close();
    }
} catch (Exception $e) {
    echo '<p style="color: red;">数据库连接失败: ' . $e->getMessage() . '</p>';
    echo '<p>请检查 db_config.php 文件中的数据库配置是否正确。</p>';
}

echo '<h3>系统文件检查</h3>';

// 检查必要文件是否存在
$requiredFiles = [
    'db_config.php',
    'init_db.php',
    'get_articles.php',
    'get_article.php',
    'add_article.php',
    'update_article.php',
    'delete_article.php',
    'index.html',
    'app.js'
];

foreach ($requiredFiles as $file) {
    if (file_exists($file)) {
        echo '<p style="color: green;">文件 ' . $file . ' 存在</p>';
    } else {
        echo '<p style="color: red;">文件 ' . $file . ' 不存在，请检查系统完整性</p>';
    }
}

echo '<h3>使用说明</h3>';
echo '<p>1. 确保小皮面板的Apache/Nginx和MySQL服务已启动</p>';
echo '<p>2. 先访问 <a href="init_db.php" target="_blank">init_db.php</a> 初始化数据库</p>';
echo '<p>3. 然后访问 <a href="index.html" target="_blank">index.html</a> 开始使用博客系统</p>';
echo '<p>4. 详细说明请查看 README.md 文件</p>';
?>