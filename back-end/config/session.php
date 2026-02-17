<?php
/**
 * Session storage: Redis only. Sessions are NOT stored in MySQL.
 * Redis must be running (e.g. redis-server) for login/session to work.
 */

function session_get_redis() {
    try {
        $redis = new Redis();
        if (@$redis->connect("127.0.0.1", 6379, 2)) {
            return $redis;
        }
    } catch (Throwable $e) { /* Redis not available */ }
    return null;
}

function session_get_user_id($token) {
    if (empty($token)) return false;
    $redis = session_get_redis();
    if (!$redis) return false;
    $userId = $redis->get($token);
    return $userId !== false ? $userId : false;
}

function session_set($token, $userId, $ttlSeconds = 3600) {
    $redis = session_get_redis();
    if (!$redis) return false;
    return $redis->setex($token, $ttlSeconds, (string) $userId);
}

function session_delete($token) {
    $redis = session_get_redis();
    if ($redis && !empty($token)) {
        $redis->del($token);
    }
}
