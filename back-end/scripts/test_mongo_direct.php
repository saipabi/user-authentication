<?php
require __DIR__ . '/../../vendor/autoload.php';

$envPath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . '.env';
if (!file_exists($envPath)) {
    echo ".env not found\n";
    exit(1);
}
$env = file_get_contents($envPath);
if (!preg_match('/^MONGO_URI\s*=\s*(.+)$/m', $env, $m)) {
    echo "MONGO_URI not found in .env\n";
    exit(1);
}
$uri = trim($m[1]);
$uri = trim($uri, "\"'");

echo "Using URI: $uri\n";

try {
    $client = new MongoDB\Client($uri);
    $dbs = $client->listDatabases();
    echo "Connected to MongoDB - databases found:\n";
    foreach ($dbs as $d) {
        echo " - " . $d->getName() . "\n";
    }
} catch (Throwable $e) {
    echo "Connection failed: " . $e->getMessage() . "\n";
    exit(1);
}
