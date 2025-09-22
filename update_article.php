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

// 检查数据是否完整
if (!isset($input['id']) || !isset($input['title']) || !isset($input['content']) || empty($input['id']) || empty($input['title']) || empty($input['content'])) {
    echo json_encode(array(
        'success' => false,
        'message' => '文章ID、标题和内容不能为空'
    ));
    exit;
}

// 连接数据库
$conn = getDbConnection();

// 转义特殊字符，防止SQL注入
$id = intval($input['id']);
$title = $conn->real_escape_string($input['title']);
$content = $conn->real_escape_string($input['content']);

// 更新文章
$sql = "UPDATE articles SET title = '$title', content = '$content' WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    // 检查是否有行被更新
    if ($conn->affected_rows > 0) {
        // 清除单篇文章缓存
        cacheDelete('article_' . $id);
        // 清除文章列表缓存
        cacheDelete('articles_list');
        
        echo json_encode(array(
            'success' => true,
            'message' => '文章更新成功'
        ));
    } else {
        echo json_encode(array(
            'success' => false,
            'message' => '未找到指定文章或文章内容未发生变化'
        ));
    }
} else {
    // 返回错误信息
    echo json_encode(array(
        'success' => false,
        'message' => '文章更新失败: ' . $conn->error
    ));
}

// 关闭连接
$conn->close();
?>