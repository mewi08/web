<?php

session_start();
require_once __DIR__ . '/../../vendor/autoload.php';

use App\Database\Connection;
use App\Services\VideoService;
use App\Models\UserModel;

if (empty($_SESSION['user_id'])) {
    http_response_code(403);
    die("Unauthorized access");
}

$pdo              = Connection::getInstance()->getConnection();
$service          = new VideoService($pdo);
$userModel        = new UserModel($pdo);

$data             = $service->getData();
$videos           = $data['videos'];
$name             = $_SESSION['name_full'];
$user_id          = $_SESSION['user_id'];
$course_id        = $_SESSION['course_id']   ?? null;
$course_name      = $_SESSION['course_name'] ?? '';
$profile_complete = $userModel->isProfileComplete((int) $user_id);
require_once __DIR__ . '/../../views/student/index.php';