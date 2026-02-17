<?php

include __DIR__ . "/../config/headers.php";
include __DIR__ . "/../config/mysql.php";

// Get Inputs
$name          = trim($_POST['name'] ?? '');
$email         = trim($_POST['email'] ?? '');
$confirm_email = trim($_POST['confirm_email'] ?? '');
$password      = $_POST['password'] ?? '';

// ================= VALIDATION =================

if (empty($name) || empty($email) || empty($confirm_email) || empty($password)) {
    echo json_encode(["status" => "fail", "message" => "All fields are required"]);
    exit;
}

if ($email !== $confirm_email) {
    echo json_encode(["status" => "fail", "message" => "Email and Confirm Email do not match"]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["status" => "fail", "message" => "Invalid email format"]);
    exit;
}

if (strlen($password) < 6) {
    echo json_encode(["status" => "fail", "message" => "Password must be at least 6 characters"]);
    exit;
}

// ================= CHECK EXISTING USER =================

$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
if (!$check) {
    echo json_encode(["status" => "fail", "message" => "Database error"]);
    exit;
}

$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo json_encode(["status" => "fail", "message" => "Email already exists"]);
    exit;
}

// ================= CREATE USER =================

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
if (!$stmt) {
    echo json_encode(["status" => "fail", "message" => "Database error"]);
    exit;
}

$stmt->bind_param("sss", $name, $email, $hash);

// ================= EXECUTE =================

if ($stmt->execute()) {

    $userId = (int) $conn->insert_id;

    // ================= MONGODB INSERT =================

    if (extension_loaded('mongodb')) {

        try {

            require_once __DIR__ . "/../config/mongodb.php";

            if (!isset($profilesCollection)) {
                throw new Exception("MongoDB collection not loaded");
            }

            $profilesCollection->insertOne([
                'user_id'    => $userId,
                'name'       => $name,
                'email'      => $email,
                'age'        => null,
                'dob'        => null,
                'contact'    => '',
                'created_at' => new MongoDB\BSON\UTCDateTime()
            ]);

        } catch (Throwable $e) {

            // Log MongoDB error (check apache/php error log)
            error_log("Mongo Insert Error: " . $e->getMessage());
        }
    }

    // ================= SUCCESS =================

    echo json_encode([
        "status"  => "success",
        "message" => "Registered successfully"
    ]);

} else {

    echo json_encode([
        "status"  => "fail",
        "message" => "Registration failed"
    ]);
}
