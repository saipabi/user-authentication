<?php
include __DIR__ . "/../config/headers.php";
include __DIR__ . "/../config/mysql.php";
include __DIR__ . "/../config/session.php";

$token = trim($_POST['token'] ?? '');

// Session check - Redis only
$userId = session_get_user_id($token);

if (!$userId) {
    echo json_encode(["status" => "fail", "message" => "Session expired. Please login."]);
    exit;
}

// Fetch profile - Prepared statement (use $res->num_rows, not $stmt->num_rows)
$userId = (int) trim($userId);
$stmt = $conn->prepare("SELECT name, email, age, dob, contact FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$res  = $stmt->get_result();
$data = $res->num_rows ? $res->fetch_assoc() : null;

if (!$data) {
    session_delete($token);
    echo json_encode(["status" => "fail", "message" => "Account not found. Please log in again."]);
    exit;
}

// Save/update profile snapshot in MongoDB (optional - must not break response)
if (extension_loaded('mongodb')) {
    try {
        include __DIR__ . "/../config/mongodb.php";
        if (isset($profilesCollection)) {
            $profilesCollection->updateOne(
                ['user_id' => (int) $userId],
                ['$set' => [
                    'name'           => $data['name'],
                    'email'          => $data['email'],
                    'age'            => $data['age'],
                    'dob'            => $data['dob'],
                    'contact'        => $data['contact'],
                    'last_viewed_at' => date('Y-m-d H:i:s')
                ]],
                ['upsert' => true]
            );
        }
    } catch (Throwable $e) { /* ignore */ }
}

echo json_encode([
    "status"  => "success",
    "name"    => $data['name'],
    "email"   => $data['email'],
    "age"     => $data['age'],
    "dob"     => $data['dob'],
    "contact" => $data['contact']
]);
