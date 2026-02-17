<?php

require __DIR__ . '/../../vendor/autoload.php';

if (class_exists(\Dotenv\Dotenv::class)) {
    $dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__, 2));
    $dotenv->safeLoad();
}

$mongoUri = getenv('MONGO_URI') ?: 'mongodb+srv://YOUR_USERNAME:YOUR_PASSWORD@cluster0.mongodb.net/internship_db';
$client = new MongoDB\Client($mongoUri);

$mongoDB = $client->internship_db;
$profilesCollection = $mongoDB->profiles;
