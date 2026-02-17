<?php

require "config/redis.php";

$redis->set("test_key", "Local Redis Working");

$value = $redis->get("test_key");

if ($value === "Local Redis Working") {
    echo "Local Redis is working perfectly ✅";
} else {
    echo "Redis NOT working ❌";
}
