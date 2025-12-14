<?php
require_once '../../vendor/autoload.php';
require_once '../../config/db.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Grade calculation function
function calculateGrade($scoreValue) {
    if ($scoreValue == 5) return 'A';
    if ($scoreValue == 4) return 'B';
    if ($scoreValue == 3) return 'C';
    if ($scoreValue == 2) return 'D';
    return 'F';
}

// Fetch data
$stmt = $pdo->query("
    SELECT 
      s.name AS student_name,
      s.class,
      q.title,
      q.quiz_type,
      qa.score,
      qa.correct,
      qa.incorrect,
      qa.submitted_at
    FROM quiz_attempts qa
    JOIN students s ON qa.student_id = s.id
    JOIN quizzes q ON qa.quiz_id = q.id
    ORDER BY qa.submitted_at DESC
");
$data = $stmt->fetchAll();

// Create spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Header title
$sheet->setCellValue('A1', 'Learning Management System - Quiz Report');
$sheet->mergeCells('A1:I1');
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

// Table headers
$sheet->fromArray([
    'Student', 'Class', 'Quiz', 'Type', 'Score', 'Correct', 'Incorrect', 'Grade', 'Date'
], NULL, 'A3');

// Data rows
$row = 4;
foreach ($data as $item) {
    $grade = calculateGrade($item['score']);
    $formattedDate = date('Y-m-d h:i A', strtotime($item['submitted_at']));

    $sheet->fromArray([
        $item['student_name'],
        $item['class'],
        $item['title'],
        ucfirst($item['quiz_type']),
        $item['score'] . "/5",
        $item['correct'],
        $item['incorrect'],
        $grade,
        $formattedDate
    ], NULL, "A$row");
    $row++;
}

// Output as Excel file
$writer = new Xlsx($spreadsheet);
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="quiz_report.xlsx"');
$writer->save('php://output');
exit;
