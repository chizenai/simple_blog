<?php
// 设置响应头为JSON格式
header('Content-Type: application/json');

// 包含Redis配置
require_once 'redis_config.php';

// 测试结果数组
$testResults = array(
    'status' => 'success',
    'message' => 'Redis集成测试',
    'results' => array()
);

// 测试1: 检查Redis扩展是否安装
function checkRedisExtension() {
    return class_exists('Redis');
}

// 测试2: 尝试连接Redis服务器
function testRedisConnection() {
    $redis = getRedisConnection();
    if ($redis === false) {
        return false;
    }
    
    // 尝试一个简单的命令来验证连接
    try {
        $redis->set('test_key', 'test_value', 10); // 设置一个10秒过期的测试键
        $value = $redis->get('test_key');
        return $value === 'test_value';
    } catch (Exception $e) {
        return false;
    }
}

// 测试3: 测试缓存设置和获取功能
function testCacheFunctions() {
    // 设置缓存
    $cacheSetResult = cacheSet('test_cache_key', array('name' => '测试', 'value' => 123), 10);
    if (!$cacheSetResult) {
        return false;
    }
    
    // 获取缓存
    $cachedData = cacheGet('test_cache_key');
    if ($cachedData === false) {
        return false;
    }
    
    // 验证缓存内容
    return isset($cachedData['name']) && $cachedData['name'] === '测试' && isset($cachedData['value']) && $cachedData['value'] === 123;
}

// 执行所有测试
$testResults['results']['redis_extension'] = array(
    'name' => 'Redis扩展检查',
    'result' => checkRedisExtension() ? '通过' : '失败',
    'message' => checkRedisExtension() ? 'Redis扩展已正确安装' : '未检测到Redis扩展，请在php.ini中启用Redis扩展'
);

$testResults['results']['redis_connection'] = array(
    'name' => 'Redis连接测试',
    'result' => testRedisConnection() ? '通过' : '失败',
    'message' => testRedisConnection() ? '成功连接到Redis服务器' : '无法连接到Redis服务器，请检查Redis服务是否启动以及配置是否正确'
);

$testResults['results']['cache_functions'] = array(
    'name' => '缓存函数测试',
    'result' => testCacheFunctions() ? '通过' : '失败',
    'message' => testCacheFunctions() ? '缓存设置和获取功能正常' : '缓存函数测试失败'
);

// 检查是否有测试失败
foreach ($testResults['results'] as $test) {
    if ($test['result'] === '失败') {
        $testResults['status'] = 'error';
        break;
    }
}

// 输出测试结果
echo json_encode($testResults, JSON_UNESCAPED_UNICODE);
?>