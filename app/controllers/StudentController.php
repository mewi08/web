<?php
session_start();

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../app/database/Connection.php';
require_once __DIR__ . '/../../app/services/VideoService.php';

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

require_once __DIR__ . '/../../views/student/index.php';