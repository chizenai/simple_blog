<?php
// Redis配置文件
define('REDIS_HOST', 'localhost');
define('REDIS_PORT', 6379);
define('REDIS_TIMEOUT', 0); // 超时时间，0表示不超时
define('REDIS_PASSWORD', ''); // 如果Redis设置了密码，请在这里填写

/**
 * 获取Redis连接
 * @return Redis|false 返回Redis连接实例或false（如果连接失败）
 */
function getRedisConnection() {
    // 检查是否安装了Redis扩展
    if (!class_exists('Redis')) {
        error_log('Redis扩展未安装');
        return false;
    }
    
    try {
        $redis = new Redis();
        // 连接Redis服务器
        $connected = $redis->connect(REDIS_HOST, REDIS_PORT, REDIS_TIMEOUT);
        
        if (!$connected) {
            error_log('Redis连接失败');
            return false;
        }
        
        // 如果设置了密码，进行认证
        if (!empty(REDIS_PASSWORD)) {
            $auth = $redis->auth(REDIS_PASSWORD);
            if (!$auth) {
                error_log('Redis认证失败');
                return false;
            }
        }
        
        return $redis;
    } catch (Exception $e) {
        error_log('Redis连接异常: ' . $e->getMessage());
        return false;
    }
}

/**
 * 缓存数据到Redis
 * @param string $key 缓存键名
 * @param mixed $value 要缓存的数据
 * @param int $expire 过期时间（秒），默认为3600秒（1小时）
 * @return bool 缓存是否成功
 */
function cacheSet($key, $value, $expire = 3600) {
    $redis = getRedisConnection();
    if (!$redis) {
        return false;
    }
    
    try {
        // 将数据序列化为JSON字符串
        $serializedValue = json_encode($value);
        if ($serializedValue === false) {
            return false;
        }
        
        if ($expire > 0) {
            return $redis->setex($key, $expire, $serializedValue);
        } else {
            return $redis->set($key, $serializedValue);
        }
    } catch (Exception $e) {
        error_log('Redis缓存设置失败: ' . $e->getMessage());
        return false;
    }
}

/**
 * 从Redis获取缓存数据
 * @param string $key 缓存键名
 * @return mixed|false 返回缓存的数据或false（如果缓存不存在）
 */
function cacheGet($key) {
    $redis = getRedisConnection();
    if (!$redis) {
        return false;
    }
    
    try {
        $value = $redis->get($key);
        if ($value === false) {
            return false;
        }
        
        // 反序列化JSON数据
        $unserializedValue = json_decode($value, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return false;
        }
        
        return $unserializedValue;
    } catch (Exception $e) {
        error_log('Redis缓存获取失败: ' . $e->getMessage());
        return false;
    }
}

/**
 * 删除Redis中的缓存数据
 * @param string $key 缓存键名
 * @return bool 删除是否成功
 */
function cacheDelete($key) {
    $redis = getRedisConnection();
    if (!$redis) {
        return false;
    }
    
    try {
        return $redis->del($key);
    } catch (Exception $e) {
        error_log('Redis缓存删除失败: ' . $e->getMessage());
        return false;
    }
}