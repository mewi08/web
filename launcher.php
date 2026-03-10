<?php
session_start();

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/app/controllers/LaunchController.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$LTI_KEY    = $_ENV['LTI_KEY'];
$LTI_SECRET = $_ENV['LTI_SECRET'];
$controller = new LaunchController();
$controller->handleLaunch();