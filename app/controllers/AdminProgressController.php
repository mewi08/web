<?php
require_once __DIR__ . '/../../vendor/autoload.php';

use App\Database\Connection;
use App\Services\VideoTrackingService;
session_start();


if (empty($_SESSION['user_id'])) {
    http_response_code(403);
    die("Unauthorized access");
}

$roles = $_SESSION['roles'] ?? '';
if (!str_contains($roles, 'Administrator')) {
    http_response_code(403);
    die("Access restricted to administrators only");
}

$pdo     = Connection::getInstance()->getConnection();
$service = new VideoTrackingService($pdo);
$data    = $service->getData();

$progress = $data['progress'];
$name     = $_SESSION['name_full'];
$course_name = $_SESSION['course_name'];


require_once __DIR__ . '/../../views/admin/progress.php';