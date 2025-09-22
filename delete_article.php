<?php
// 设置响应头为JSON格式
header('Content-Type: application/json');

// 包含数据库配置
require_once 'db_config.php';
// 包含Redis配置
require_once 'redis_config.php';

// 检查请求方法是否为POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(array(
        'success' => false,
        'message' => '只允许POST请求'
    ));
    exit;
}

// 获取POST数据
$input = json_decode(file_get_contents('php://input'), true);

// 检查是否提供了文章ID
if (!isset($input['id']) || empty($input['id'])) {
    echo json_encode(array(
        'success' => false,
        'message' => '未提供文章ID'
    ));
    exit;
}

// 连接数据库
$conn = getDbConnection();

// 获取文章ID
$id = intval($input['id']);

// 删除文章
$sql = "DELETE FROM articles WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    // 检查是否有行被删除
    if ($conn->affected_rows > 0) {
        // 清除单篇文章缓存
        cacheDelete('article_' . $id);
        // 清除文章列表缓存
        cacheDelete('articles_list');
        
        echo json_encode(array(
            'success' => true,
            'message' => '文章删除成功'
        ));
    } else {
        echo json_encode(array(
            'success' => false,
            'message' => '未找到指定文章'
        ));
    }
} else {
    // 返回错误信息
    echo json_encode(array(
        'success' => false,
        'message' => '文章删除失败: ' . $conn->error
    ));
}

// 关闭连接
$conn->close();
?>