<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
adminAuth();

// Fetch student/class filter options
$students = $pdo->query("SELECT id, name FROM students WHERE is_deleted = 0")->fetchAll();
$classes = $pdo->query("SELECT DISTINCT class FROM students WHERE is_deleted = 0")->fetchAll();

// Filter handling
$conditions = ["1=1"];
$params = [];

if (!empty($_GET['student_id'])) {
    $conditions[] = "qa.student_id = ?";
    $params[] = $_GET['student_id'];
}
if (!empty($_GET['class'])) {
    $conditions[] = "s.class = ?";
    $params[] = $_GET['class'];
}
if (!empty($_GET['quiz_type'])) {
    $conditions[] = "q.quiz_type = ?";
    $params[] = $_GET['quiz_type'];
}
if (!empty($_GET['from']) && !empty($_GET['to'])) {
    $conditions[] = "qa.submitted_at BETWEEN ? AND ?";
    $params[] = $_GET['from'] . " 00:00:00";
    $params[] = $_GET['to'] . " 23:59:59";
}

$sql = "
SELECT qa.*, s.name AS student_name, s.class, q.title AS quiz_title, q.quiz_type
FROM quiz_attempts qa
JOIN students s ON qa.student_id = s.id
JOIN quizzes q ON qa.quiz_id = q.id
WHERE " . implode(" AND ", $conditions) . "
ORDER BY qa.submitted_at DESC
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$attempts = $stmt->fetchAll();

// Function to calculate grade (optional)
function calculateGrade($scoreValue) {
  if ($scoreValue == 5) return 'A';
  if ($scoreValue == 4) return 'B';
  if ($scoreValue == 3) return 'C';
  if ($scoreValue == 2) return 'D';
  return 'F';
}


?>
<!DOCTYPE html>
<html>
<head>
  <title>Quiz Reports</title>
  <link href="../../assets/css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/../includes/header.php'; ?>
<div class="container py-4">
  <h4 class="mb-4">Quiz Reports</h4>
  <div class="mb-3" >
    <a href="export_excel.php" class="btn btn-success">Export to Excel</a>
    <a href="export_pdf.php" class="btn btn-danger">Export to PDF</a>
    <a href="import_students.php" class="btn btn-secondary">Import Students</a>
  </div>
  <form class="row g-2 mb-4">
    <div class="col-md-2">
      <select name="student_id" class="form-select">
        <option value="">All Students</option>
        <?php foreach ($students as $s): ?>
          <option value="<?= $s['id'] ?>" <?= ($_GET['student_id'] ?? '') == $s['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($s['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2">
      <select name="class" class="form-select">
        <option value="">All Classes</option>
        <?php foreach ($classes as $c): ?>
          <option value="<?= $c['class'] ?>" <?= ($_GET['class'] ?? '') == $c['class'] ? 'selected' : '' ?>><?= $c['class'] ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2">
      <select name="quiz_type" class="form-select">
        <option value="">All Types</option>
        <option value="timed" <?= ($_GET['quiz_type'] ?? '') === 'timed' ? 'selected' : '' ?>>Timed</option>
        <option value="deadline" <?= ($_GET['quiz_type'] ?? '') === 'deadline' ? 'selected' : '' ?>>Deadline</option>
      </select>
    </div>
    <div class="col-md-2">
      <input type="date" name="from" value="<?= $_GET['from'] ?? '' ?>" class="form-control">
    </div>
    <div class="col-md-2">
      <input type="date" name="to" value="<?= $_GET['to'] ?? '' ?>" class="form-control">
    </div>
    <div class="col-md-2">
      <button class="btn btn-primary w-100">Filter</button>
    </div>
  </form>
  <table class="table table-bordered">
    <thead class="table-dark">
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
    <tbody>
      <?php foreach ($attempts as $a): ?>
        <tr>
          <td><?= htmlspecialchars($a['student_name']) ?></td>
          <td><?= htmlspecialchars($a['class']) ?></td>
          <td><?= htmlspecialchars($a['quiz_title']) ?></td>
          <td><?= ucfirst($a['quiz_type']) ?></td>
          <td><?= $a['score'] ?>/5</td>
          <td><?= $a['correct'] ?></td>
          <td><?= $a['incorrect'] ?></td>
          <td><?= calculateGrade($a['score']) ?></td>
          <td><?= date('Y-m-d', strtotime($a['submitted_at'])) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
