<?php
require "config/mongodb.php";

$profilesCollection->insertOne([
    'user_id' => 0,
    'name' => 'MongoDB test',
    'email' => 'test@example.com',
    'created_at' => date('Y-m-d H:i:s')
]);

echo "MongoDB Atlas is working perfectly";
