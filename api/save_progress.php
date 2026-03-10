<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/controllers/VideoTrackingController.php';

header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["error" => "Only POST allowed"]);
    exit;
}

try {
    $pdo = Connection::getInstance()->getConnection();
    $controller = new VideoTrackingController($pdo);
    $controller->save();
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}