<?php
// 设置响应头为JSON格式
header('Content-Type: application/json');

// 包含数据库配置
require_once 'db_config.php';
// 包含Redis配置
require_once 'redis_config.php';

// 定义缓存键
$cacheKey = 'articles_list';

// 尝试从Redis获取缓存
$cachedArticles = cacheGet($cacheKey);

// 如果缓存存在，直接返回缓存数据
if ($cachedArticles !== false) {
    echo json_encode(array(
        'success' => true,
        'data' => $cachedArticles,
        'from_cache' => true
    ));
    exit;
}

// 连接数据库
$conn = getDbConnection();

// 查询文章
$sql = "SELECT id, title, content, created_at, updated_at FROM articles ORDER BY created_at DESC";
$result = $conn->query($sql);

$articles = array();

if ($result->num_rows > 0) {
    // 输出每行数据
    while($row = $result->fetch_assoc()) {
        $articles[] = $row;
    }
}

// 缓存结果到Redis，有效期300秒（5分钟）
cacheSet($cacheKey, $articles, 300);

// 返回JSON格式的文章列表
echo json_encode(array(
    'success' => true,
    'data' => $articles
));

// 关闭连接
$conn->close();
?>