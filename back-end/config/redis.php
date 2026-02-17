<?php

require __DIR__ . '/../../vendor/autoload.php';

if (class_exists(\Dotenv\Dotenv::class)) {
    $dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__, 2));
    $dotenv->safeLoad();
}

$redisHost = getenv('REDIS_HOST') ?: '127.0.0.1';
$redisPort = getenv('REDIS_PORT') ?: 6379;
$redisPass = getenv('REDIS_PASS') ?: null;

$redis = new Redis();
$redis->connect($redisHost, (int)$redisPort);

if ($redisPass) {
    try {
        $redis->auth($redisPass);
    } catch (Throwable $e) { /* ignore auth errors */ }
}
