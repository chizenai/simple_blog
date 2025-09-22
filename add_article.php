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
if (!isset($input['title']) || !isset($input['content']) || empty($input['title']) || empty($input['content'])) {
    echo json_encode(array(
        'success' => false,
        'message' => '标题和内容不能为空'
    ));
    exit;
}

// 连接数据库
$conn = getDbConnection();

// 转义特殊字符，防止SQL注入
$title = $conn->real_escape_string($input['title']);
$content = $conn->real_escape_string($input['content']);

// 插入文章
$sql = "INSERT INTO articles (title, content) VALUES ('$title', '$content')";

if ($conn->query($sql) === TRUE) {
    // 获取新插入文章的ID
    $newArticleId = $conn->insert_id;
    
    // 清除文章列表缓存，确保用户能看到最新的文章列表
    cacheDelete('articles_list');
    
    // 返回成功信息和新文章ID
    echo json_encode(array(
        'success' => true,
        'message' => '文章添加成功',
        'data' => array(
            'id' => $newArticleId
        )
    ));
} else {
    // 返回错误信息
    echo json_encode(array(
        'success' => false,
        'message' => '文章添加失败: ' . $conn->error
    ));
}

// 关闭连接
$conn->close();
?>