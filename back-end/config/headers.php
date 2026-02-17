<?php
/**
 * CORS Configuration
 * Allows access only from specific trusted domains.
 */

// 1. Define your trusted Frontend domains here
$allowed_origins = [
    'http://localhost',            // Local development
    'http://localhost:3000',       // React/Vue local dev
    'http://127.0.0.1',            // Local development
    'http://localhost/user-authentication/front-end/html/login.html'      // YOUR ACTUAL LOGIN/REGISTER DOMAIN
];

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

// 2. Check if the request origin is in our trusted list
if (in_array($origin, $allowed_origins)) {
    header('Access-Control-Allow-Origin: ' . $origin);
}

// 3. Define allowed methods and headers
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=utf-8');

// 4. Handle the Preflight (OPTIONS) request
// Browsers send this BEFORE the actual Login/Register POST request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

