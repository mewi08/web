<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\VideoController;
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["error" => "Only POST allowed"]);
    return;
}

try {
    $controller = new VideoController();
    $controller->upload();
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}