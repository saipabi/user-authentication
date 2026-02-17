<?php
require __DIR__ . '/../../vendor/autoload.php';

// Load .env if available
if (class_exists(\Dotenv\Dotenv::class)) {
    $dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__, 2));
    $dotenv->safeLoad();
}

$email = $argv[1] ?? null;
if (!$email) {
    echo "Usage: php find_profile.php <email>\n";
    exit(1);
}

$mongoUri = getenv('MONGO_URI') ?: null;
if (!$mongoUri) {
    $envPath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . '.env';
    if (file_exists($envPath) && preg_match('/^MONGO_URI\s*=\s*(.+)$/m', file_get_contents($envPath), $m)) {
        $mongoUri = trim($m[1], "\"'");
    }
}
if (!$mongoUri) {
    echo "MONGO_URI not set\n";
    exit(1);
}

$mongoUri = trim($mongoUri, "\"'");

try {
    $client = new MongoDB\Client($mongoUri);
    $db = $client->internship_db;
    $coll = $db->profiles;

    $doc = $coll->findOne(['email' => $email]);
    if ($doc) {
        echo json_encode($doc, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n";
        exit(0);
    } else {
        echo "not found\n";
        exit(2);
    }
} catch (Throwable $e) {
    echo "error: " . $e->getMessage() . "\n";
    exit(1);
}
