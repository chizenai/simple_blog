<?php
// 设置响应头为JSON格式
header('Content-Type: application/json');

// 包含数据库配置
require_once 'db_config.php';

// 检查是否提供了文章ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo json_encode(array(
        'success' => false,
        'message' => '未提供文章ID'
    ));
    exit;
}

// 连接数据库
$conn = getDbConnection();

// 获取文章ID
$id = intval($_GET['id']);

// 查询文章
$sql = "SELECT id, title, content, created_at, updated_at FROM articles WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // 获取文章数据
    $article = $result->fetch_assoc();
    
    // 返回JSON格式的文章
    echo json_encode(array(
        'success' => true,
        'data' => $article
    ));
} else {
    // 未找到文章
    echo json_encode(array(
        'success' => false,
        'message' => '未找到指定文章'
    ));
}

// 关闭连接
$conn->close();
?>