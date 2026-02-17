<?php
include __DIR__ . "/../config/headers.php";
include __DIR__ . "/../config/mysql.php";
include __DIR__ . "/../config/session.php";

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Validation
if (empty($email) || empty($password)) {
    echo json_encode(["status" => "fail", "message" => "Email and password are required"]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["status" => "fail", "message" => "Invalid email format"]);
    exit;
}

// Fetch user - Prepared statement
$stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$res  = $stmt->get_result();
$user = $res->fetch_assoc();

if ($user && password_verify($password, $user['password'])) {

    $token = bin2hex(random_bytes(32));
    if (!session_set($token, $user['id'], 3600)) {
        echo json_encode(["status" => "fail", "message" => "Session service (Redis) unavailable. Please start Redis."]);
        exit;
    }

    if (extension_loaded('mongodb')) {
        try {
            include __DIR__ . "/../config/mongodb.php";
            if (isset($profilesCollection)) {
                $profilesCollection->updateOne(
                    ['user_id' => (int) $user['id']],
                    ['$set' => ['last_login' => date('Y-m-d H:i:s'), 'email' => $email]],
                    ['upsert' => true]
                );
            }
        } catch (Throwable $e) { /* ignore */ }
    }

    echo json_encode([
        "status" => "success",
        "token"  => $token
    ]);

} else {
    echo json_encode([
        "status"  => "fail",
        "message" => "Invalid email or password"
    ]);
}
