<?php

include __DIR__ . "/../config/headers.php";
include __DIR__ . "/../config/mysql.php";
include __DIR__ . "/../config/session.php";

// ================= INPUT =================

$token   = $_POST['token'] ?? '';
$age     = $_POST['age'] ?? '';
$dob     = $_POST['dob'] ?? '';
$contact = trim($_POST['contact'] ?? '');

// ================= SESSION CHECK =================

$userId = session_get_user_id($token);

if (!$userId) {
    echo json_encode(["status" => "fail", "message" => "Session expired. Please login."]);
    exit;
}

// ================= VALIDATION =================

if (!empty($age) && (!is_numeric($age) || (int)$age < 0 || (int)$age > 150)) {
    echo json_encode(["status" => "fail", "message" => "Age must be between 0 and 150"]);
    exit;
}

// ================= PREP VALUES =================

$ageInt      = (!empty($age) && is_numeric($age)) ? (int)$age : -1;
$dobVal      = !empty($dob) ? $dob : '';
$contactVal  = $contact;

// ================= UPDATE MYSQL =================

$stmt = $conn->prepare("
    UPDATE users 
    SET age = NULLIF(?, -1), 
        dob = NULLIF(?, ''), 
        contact = ? 
    WHERE id = ?
");

$stmt->bind_param("issi", $ageInt, $dobVal, $contactVal, $userId);

if ($stmt->execute()) {

    // ================= UPDATE MONGODB =================

    if (extension_loaded('mongodb')) {

        try {

            require_once __DIR__ . "/../config/mongodb.php";

            if (!isset($profilesCollection)) {
                throw new Exception("MongoDB collection not loaded");
            }

            $ageForMongo = ($ageInt === -1) ? null : $ageInt;
            $dobForMongo = !empty($dob) ? $dob : null;

            $profilesCollection->updateOne(
                ['user_id' => (int)$userId],
                [
                    '$set' => [
                        'age'        => $ageForMongo,
                        'dob'        => $dobForMongo,
                        'contact'    => $contactVal,
                        'updated_at' => new MongoDB\BSON\UTCDateTime()
                    ]
                ],
                ['upsert' => true]
            );

        } catch (Throwable $e) {

            error_log("Mongo Update Error: " . $e->getMessage());
        }
    }

    echo json_encode([
        "status"  => "success",
        "message" => "Profile updated"
    ]);

} else {

    echo json_encode([
        "status"  => "fail",
        "message" => "Update failed"
    ]);
}
