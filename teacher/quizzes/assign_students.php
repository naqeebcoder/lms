<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
teacherAuth();

$quiz_id = $_GET['quiz_id'] ?? null;

$stmt = $pdo->prepare("SELECT * FROM quizzes WHERE id = ? AND teacher_id = ?");
$stmt->execute([$quiz_id, $_SESSION['teacher']]);
$quiz = $stmt->fetch();
if (!$quiz) {
    die("Quiz not found or unauthorized access.");
}

$students = $pdo->query("SELECT id, name FROM students WHERE is_deleted = 0")->fetchAll();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    $pdo->prepare("DELETE FROM quiz_assignments WHERE quiz_id = ?")->execute([$quiz_id]);

 
    if (!empty($_POST['students'])) {
        $stmt = $pdo->prepare("INSERT INTO quiz_assignments (quiz_id, student_id) VALUES (?, ?)");
        foreach ($_POST['students'] as $student_id) {
            $stmt->execute([$quiz_id, $student_id]);
        }
        $success = "Students assigned successfully.";
    } else {
        $error = "Please select at least one student.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Assign Students</title>
  <link href="../../assets/css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/../includes/header.php'; ?>
<div class="container py-4">
  <h4 class="mb-4">Assign Students to Quiz: <strong><?= htmlspecialchars($quiz['title']) ?></strong></h4>

  <?php if (isset($success)): ?>
    <div class="alert alert-success"><?= $success ?></div>
  <?php elseif (isset($error)): ?>
    <div class="alert alert-danger"><?= $error ?></div>
  <?php endif; ?>

  <form method="POST" class="card p-4 shadow-sm bg-light">
    <div class="mb-3">
      <label class="form-label">Select Students</label>
      <?php foreach ($students as $s): ?>
        <div class="form-check">
          <input type="checkbox" name="students[]" value="<?= $s['id'] ?>" class="form-check-input" id="s<?= $s['id'] ?>">
          <label class="form-check-label" for="s<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></label>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="d-flex justify-content-between">
      <a href="index.php" class="btn btn-secondary">← Back</a>
      <button type="submit" class="btn btn-primary">Assign Students</button>
    </div>
  </form>
</div>
</body>
</html>
