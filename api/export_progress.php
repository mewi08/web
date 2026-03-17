<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Database\Connection;
use App\Services\VideoTrackingService;
use App\Services\ExportService;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

session_start();

if (empty($_SESSION['user_id'])) {
    http_response_code(403);
    exit;
}

$roles = $_SESSION['roles'] ?? '';
if (!str_contains($roles, 'Administrator')) {
    http_response_code(403);
    exit;
}

$pdo      = Connection::getInstance()->getConnection();
$service  = new VideoTrackingService($pdo);
$export   = new ExportService();

$progress    = $service->getProgress();
$spreadsheet = $export->generateProgressExcel($progress);

$filename = 'progress_' . date('Y-m-d') . '.xlsx';
ob_end_clean();
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;