<?php
namespace App\Services;

use PhpOffice\PhpSpreadsheet\Spreadsheet;

class ExportService {

    public function generateProgressExcel(array $progress): Spreadsheet{

    $spreadsheet = new Spreadsheet();
    $sheet       = $spreadsheet->getActiveSheet();

    // Headers
    $sheet->setCellValue('A1', 'Student Name');
    $sheet->setCellValue('B1', 'Course Name');
    $sheet->setCellValue('C1', 'Video Title');
    $sheet->setCellValue('D1', 'Percentage');
    $sheet->setCellValue('E1', 'Status');
    $sheet->setCellValue('F1', 'Started At');
    $sheet->setCellValue('G1', 'Completed At');
    $sheet->setCellValue('H1', 'Last Activity');

    // Data
    $row = 2;
    foreach ($progress as $p) {
        $sheet->setCellValue('A' . $row, $p['student_name']);
        $sheet->setCellValue('B' . $row, $p['course_name']);
        $sheet->setCellValue('C' . $row, $p['video_title']);
        $sheet->setCellValue('D' . $row, $p['percentage'] . '%');
        $sheet->setCellValue('E' . $row, $p['status']);
        $sheet->setCellValue('F' . $row, $p['started_at'] ?? '-');
        $sheet->setCellValue('G' . $row, $p['completed_at'] ?? '-');
        $sheet->setCellValue('H' . $row, $p['last_activity']);
        $row++;
    }
        return $spreadsheet;
    }
}