<?php

include __DIR__ . "/../config/headers.php";
include __DIR__ . "/../config/session.php";

// ================= INPUT =================

$token = $_POST['token'] ?? '';

// ================= LOGOUT LOGIC =================

if ($token) {
    $userId = session_get_user_id($token);
    
    if (extension_loaded('mongodb')) {
        try {
            require_once __DIR__ . "/../config/mongodb.php";
            
            if (isset($profilesCollection) && $userId) {
                $profilesCollection->updateOne(
                    ['user_id' => (int)$userId],
                    ['$set' => ['last_logout' => new MongoDB\BSON\UTCDateTime()]]
                );
            }
        } catch (Throwable $e) {
            error_log("Mongo Logout Error: " . $e->getMessage());
        }
    }
    
    session_delete($token);
}

// ================= RESPONSE =================

echo json_encode(["status" => "success"]);

?>
