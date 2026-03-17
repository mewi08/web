<?php

require_once __DIR__ . '/../vendor/autoload.php';
use App\Controllers\VideoTrackingController;
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["error" => "Only POST allowed"]);
    return;
}

try {
    $controller = new VideoTrackingController();
    $controller->save();
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}