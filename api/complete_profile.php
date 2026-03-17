<?php

header("Content-Type: application/json");

require_once __DIR__ . '/../vendor/autoload.php';

use App\Database\Connection;
use App\Models\UserModel;

session_start();

if (empty($_SESSION['user_id'])) {
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["error" => "Only POST allowed"]);
    exit;
}

$raw  = file_get_contents("php://input");
$data = json_decode($raw, true);

if (!$data) {
    echo json_encode(["error" => "Invalid JSON"]);
    exit;
}

try {
    $data['moodle_id'] = (int) $_SESSION['user_id'];

    $pdo       = Connection::getInstance()->getConnection();
    $userModel = new UserModel($pdo);
    $result    = $userModel->completeProfile($data);

    echo json_encode([
        "status" => $result ? "success" : "error"
    ]);
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}