<?php
require __DIR__ . '/../../vendor/autoload.php';

if (class_exists(\Dotenv\Dotenv::class)) {
    $dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__, 2));
    $dotenv->safeLoad();
}

var_export(getenv('MONGO_URI'));
