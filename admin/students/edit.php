<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
include __DIR__ . '/../includes/header.php';

adminAuth();
$id = $_GET['id'];
$s = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$s->execute([$id]);
$data = $s->fetch();
if ($_POST) {
    $pdo->prepare("UPDATE students SET name = ?, class = ?, roll_no = ? WHERE id = ?")
        ->execute([$_POST['name'], $_POST['class'], $_POST['roll_no'], $id]);
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Student</title>
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <h4>Edit Student</h4>
  <form method="POST" class="card p-4 shadow-sm bg-light">

  <div class="mb-3">

    <div class="mb-3">
      <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
      <input type="text" name="name" value="<?= $data['name'] ?>" class="form-control">
    </div>

    <div class="mb-3">
      <label for="name" class="form-label">Class <span class="text-danger">*</span></label>
      <input type="text" name="class" value="<?= $data['class'] ?>" class="form-control">
    </div>

    <div class="mb-3">

      <label for="name" class="form-label">Roll No <span class="text-danger">*</span></label>
      <input type="text" name="roll_no" value="<?= $data['roll_no'] ?>" class="form-control">
    </div>
   
    <div class="d-flex justify-content-between">
      <a href="index.php" class="btn btn-secondary">← Cancel</a>
      <button type="submit" class="btn btn-success">Update</button>
    </div>
    
  </form>
</div>
</body>
</html>
