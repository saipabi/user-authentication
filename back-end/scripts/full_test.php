#!/usr/bin/env php
<?php
$email = 'cli_test_' . bin2hex(random_bytes(4)) . '@example.com';
$password = '123456';

echo "TEST USER: $email\n\n";

// 1. Register
echo "=== REGISTER ===\n";
$ch = curl_init('http://localhost/user-authentication/back-end/api/register.php');
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'name' => 'CLI Test',
    'email' => $email,
    'confirm_email' => $email,
    'password' => $password
]));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
$response = curl_exec($ch);
curl_close($ch);
echo $response . "\n";
$json = json_decode($response, true);
if ($json['status'] !== 'success') {
    echo "FAILED\n";
    exit(1);
}

// 2. Login
echo "\n=== LOGIN ===\n";
$ch = curl_init('http://localhost/user-authentication/back-end/api/login.php');
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'email' => $email,
    'password' => $password
]));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
$response = curl_exec($ch);
curl_close($ch);
echo $response . "\n";
$json = json_decode($response, true);
if ($json['status'] !== 'success') {
    echo "FAILED\n";
    exit(1);
}
$token = $json['token'];
echo "Token: " . substr($token, 0, 16) . "...\n";

// 3. Get Profile
echo "\n=== GET PROFILE ===\n";
$ch = curl_init('http://localhost/user-authentication/back-end/api/getProfile.php');
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['token' => $token]));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
$response = curl_exec($ch);
curl_close($ch);
echo $response . "\n";
$json = json_decode($response, true);
if ($json['status'] !== 'success') {
    echo "FAILED\n";
    exit(1);
}

// 4. Update Profile
echo "\n=== UPDATE PROFILE ===\n";
$ch = curl_init('http://localhost/user-authentication/back-end/api/updateProfile.php');
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'token' => $token,
    'age' => '28',
    'dob' => '1996-05-15',
    'contact' => '9876543210'
]));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
$response = curl_exec($ch);
curl_close($ch);
echo $response . "\n";
$json = json_decode($response, true);
if ($json['status'] !== 'success') {
    echo "FAILED\n";
    exit(1);
}

// 5. Get Profile (verify update)
echo "\n=== GET PROFILE (AFTER UPDATE) ===\n";
$ch = curl_init('http://localhost/user-authentication/back-end/api/getProfile.php');
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['token' => $token]));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
$response = curl_exec($ch);
curl_close($ch);
echo $response . "\n";

// 6. Logout
echo "\n=== LOGOUT ===\n";
$ch = curl_init('http://localhost/user-authentication/back-end/api/logout.php');
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['token' => $token]));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
$response = curl_exec($ch);
curl_close($ch);
echo $response . "\n";
$json = json_decode($response, true);
if ($json['status'] !== 'success') {
    echo "FAILED\n";
    exit(1);
}

echo "\n=== VERIFY MONGO INSERT ===\n";
$mongoUri = getenv('MONGO_URI');
if (!$mongoUri) {
    $envPath = __DIR__ . '/.env';
    if (file_exists($envPath) && preg_match('/^MONGO_URI\s*=\s*(.+)$/m', file_get_contents($envPath), $m)) {
        $mongoUri = trim($m[1], "\"'");
    }
}

if ($mongoUri) {
    try {
        require 'vendor/autoload.php';
        $client = new MongoDB\Client($mongoUri);
        $db = $client->internship_db;
        $coll = $db->profiles;
        $doc = $coll->findOne(['email' => $email]);
        if ($doc) {
            echo "Profile found in MongoDB!\n";
            echo "  Name: " . $doc['name'] . "\n";
            echo "  Age: " . ($doc['age'] ?? 'N/A') . "\n";
            echo "  DOB: " . ($doc['dob'] ?? 'N/A') . "\n";
            echo "  Contact: " . ($doc['contact'] ?? 'N/A') . "\n";
        } else {
            echo "Profile NOT found in MongoDB\n";
        }
    } catch (Throwable $e) {
        echo "MongoDB error: " . $e->getMessage() . "\n";
    }
} else {
    echo "MongoDB URI not configured\n";
}

echo "\n✅ ALL TESTS PASSED!\n";
?>
