<?php
// 设置响应头为JSON格式
header('Content-Type: application/json');

// 包含数据库配置
require_once 'db_config.php';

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

// 返回JSON格式的文章列表
echo json_encode(array(
    'success' => true,
    'data' => $articles
));

// 关闭连接
$conn->close();
?>