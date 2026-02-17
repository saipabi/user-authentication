<?php
$conn = new mysqli(
    "mysql-233abac6-saipabi123.aivencloud.com",
    "avnadmin",
    "YOUR_PASSWORD",
    "internship_db",
    18809
);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "MySQL Connected Successfully!";
