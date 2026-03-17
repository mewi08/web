<?php
session_start();

require_once __DIR__ . '/../../vendor/autoload.php';
use App\Database\Connection;
use App\Services\VideoTrackingService;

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

$stats = $data['stats'] ?? [];
$name  = $_SESSION['name_full'];

require_once __DIR__ . '/../../views/admin/stats.php';