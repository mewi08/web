<?php
session_start();

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../app/database/Connection.php';

if (empty($_SESSION['user_id'])) {
    http_response_code(403);
    die("Unauthorized access");
}

$roles = $_SESSION['roles'] ?? '';
if (!str_contains($roles, 'Administrator')) {
    http_response_code(403);
    die("Access restricted to administrators only");
}

$name = $_SESSION['name_full'];

require_once __DIR__ . '/../../views/admin/upload.php';