<?php

header("Content-Type: application/json");

require_once __DIR__ . '/../app/controllers/VideoController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["error" => "Only POST allowed"]);
    exit;
}

try {
    $pdo = Connection::getInstance()->getConnection();
    $controller = new VideoController($pdo);
    $controller->upload();
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}