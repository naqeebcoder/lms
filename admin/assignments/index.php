<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
include __DIR__ . '/../includes/header.php';

adminAuth();
$students = $pdo->query("SELECT * FROM students WHERE is_deleted = 0")->fetchAll();
$teachers = $pdo->query("SELECT * FROM teachers WHERE is_deleted = 0")->fetchAll();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO student_teacher (student_id, teacher_id) VALUES (?, ?)");
    $stmt->execute([$_POST['student_id'], $_POST['teacher_id']]);
    $message = "Assigned successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Assign Students to Teachers</title>
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <h4 class="mb-4">Assign Students to Teachers</h4>
  <?php if (isset($message)): ?><div class="alert alert-success"><?= $message ?></div><?php endif; ?>
  <form method="POST">
    <div class="row">
      <div class="col-md-5 mb-3">
       <label class="form-label">Student <span class="text-danger">*</span></label>
        <select name="student_id" class="form-select" required>
          <option> Select Student</option>
          <?php foreach ($students as $s): ?>
            <option value="<?= $s['id'] ?>"><?= $s['name'] ?> (<?= $s['roll_no'] ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-5 mb-3">
       <label class="form-label">Teacher <span class="text-danger">*</span></label>
        <select name="teacher_id" class="form-select" required>
        <option> Select Teacher</option>
          <?php foreach ($teachers as $t): ?>
            <option value="<?= $t['id'] ?>"><?= $t['name'] ?> (<?= $t['email'] ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
  
      <div class="col-md-2">
      <label>&nbsp;</label>

      <button class="btn btn-primary w-100">Assign</button>
    </div>
    </div>
  </form>
</div>
</body>
</html>
