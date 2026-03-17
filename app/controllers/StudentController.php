<?php

session_start();
error_log("SESSION course_name: " . json_encode($_SESSION));
require_once __DIR__ . '/../../vendor/autoload.php';

use App\Database\Connection;
use App\Services\VideoService;

if (empty($_SESSION['user_id'])) {
    http_response_code(403);
    die("Unauthorized access");
}

$pdo     = Connection::getInstance()->getConnection();
$service = new VideoService($pdo);
$data    = $service->getData();
$videos    = $data['videos'];
$name      = $_SESSION['name_full'];
$user_id   = $_SESSION['user_id'];
$course_id = $_SESSION['course_id'];
$course_name = $_SESSION['course_name'] ?? 'Unknown Course';

require_once __DIR__ . '/../../views/student/index.php';