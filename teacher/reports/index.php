<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
teacherAuth();

// Fetch filter options
$students = $pdo->query("SELECT id, name FROM students WHERE is_deleted = 0")->fetchAll();

// Build filter query
$conditions = ["q.teacher_id = ?"];
$params = [$_SESSION['teacher']];

if (!empty($_GET['student_id'])) {
    $conditions[] = "qa.student_id = ?";
    $params[] = $_GET['student_id'];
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

// Grade calculator
function calculateGrade($scoreValue) {
  if ($scoreValue == 5) return 'A';
  if ($scoreValue == 4) return 'B';
  if ($scoreValue == 3) return 'C';
  if ($scoreValue == 2) return 'D';
  return 'F';
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$reports = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Student Quiz Reports</title>
  <link href="../../assets/css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/../includes/header.php'; ?>
<div class="container py-4">
  <h4 class="mb-4">Student Quiz Reports</h4>
  <div class="mb-3" >
    <a href="export_excel.php" class="btn btn-success">Export to Excel</a>
    <a href="export_pdf.php" class="btn btn-danger">Export to PDF</a>
    <a href="import_students.php" class="btn btn-secondary">Import Students</a>
  </div>
  <!-- Filter Form -->
  <form method="GET" class="row g-3 mb-4">
    <div class="col-md-3">
      <label class="form-label">Student</label>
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
      <label class="form-label">Quiz Type</label>
      <select name="quiz_type" class="form-select">
        <option value="">All Types</option>
        <option value="timed" <?= ($_GET['quiz_type'] ?? '') === 'timed' ? 'selected' : '' ?>>Timed</option>
        <option value="deadline" <?= ($_GET['quiz_type'] ?? '') === 'deadline' ? 'selected' : '' ?>>Deadline</option>
      </select>
    </div>

    <div class="col-md-3">
      <label class="form-label">From</label>
      <input type="date" name="from" class="form-control" value="<?= $_GET['from'] ?? '' ?>">
    </div>

    <div class="col-md-3">
      <label class="form-label">To</label>
      <input type="date" name="to" class="form-control" value="<?= $_GET['to'] ?? '' ?>">
    </div>

    <div class="col-md-1 d-grid align-items-end">
      <button class="btn btn-primary">Filter</button>
    </div>
  </form>

  <!-- Report Table -->
  <table class="table table-bordered table-striped">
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
      <?php if (count($reports)): ?>
        <?php foreach ($reports as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['student_name']) ?></td>
            <td><?= htmlspecialchars($r['class']) ?></td>
            <td><?= htmlspecialchars($r['quiz_title']) ?></td>
            <td><?= ucfirst($r['quiz_type']) ?></td>
            <td><?= $r['score'] ?>/5</td>
            <td><?= $r['correct'] ?></td>
            <td><?= $r['incorrect'] ?></td>
            <td><?= calculateGrade($r['score']) ?></td>
            <td><?= date('Y-m-d', strtotime($r['submitted_at'])) ?></td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="9" class="text-center">No reports found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</body>
</html>
