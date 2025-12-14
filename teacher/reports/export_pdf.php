<?php
require_once '../../vendor/autoload.php';
require_once '../../config/db.php';
use Dompdf\Dompdf;

// Fetch quiz report data
$stmt = $pdo->query("
  SELECT 
    s.name AS student_name, 
    s.class, 
    q.title AS quiz_title, 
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

// Grade calculation function
function calculateGrade($scoreValue) {
  if ($scoreValue == 5) return 'A';
  if ($scoreValue == 4) return 'B';
  if ($scoreValue == 3) return 'C';
  if ($scoreValue == 2) return 'D';
  return 'F';
}

// HTML output
$html = '
<style>
  body { font-family: DejaVu Sans, sans-serif; }
  h1, h3 { text-align: center; margin: 5px 0; }
  table { width: 100%; border-collapse: collapse; margin-top: 20px; }
  th, td { border: 1px solid #000; padding: 5px; text-align: center; }
</style>

<h1>Learning Management System</h1>
<h3>Quiz Report</h3>

<table>
  <thead>
    <tr>
      <th>Student</th>
      <th>Class</th>
      <th>Quiz</th>
      <th>Type</th>
      <th>Score</th>
      <th>Correct</th>
      <th>Incorrect</th>
      <th>Grade</th>
      <th>Date</th>
    </tr>
  </thead>
  <tbody>';

foreach ($data as $d) {
  $grade = calculateGrade($d['score']);
  $date = date('Y-m-d h:i A', strtotime($d['submitted_at']));
  $html .= "<tr>
    <td>{$d['student_name']}</td>
    <td>{$d['class']}</td>
    <td>{$d['quiz_title']}</td>
    <td>" . ucfirst($d['quiz_type']) . "</td>
    <td>{$d['score']}/5</td>
    <td>{$d['correct']}</td>
    <td>{$d['incorrect']}</td>
    <td>{$grade}</td>
    <td>{$date}</td>
  </tr>";
}

$html .= '</tbody></table>';

// Generate and output PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("quiz_report.pdf", ["Attachment" => true]);
exit;
