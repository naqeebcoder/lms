<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
adminAuth();

if ($_POST) {
    $stmt = $pdo->prepare("INSERT INTO students (name, class, roll_no) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['name'], $_POST['class'], $_POST['roll_no']]);
    $_SESSION['success'] = "Student added successfully!";
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Add Student</title>
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="container py-4">
  <h4 class="mb-3">Add Student</h4>

  <form method="POST" class="card p-4 shadow-sm bg-light">
    <div class="mb-3">
      <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
      <input type="text" name="name" class="form-control" placeholder="Enter Name" required>
    </div>

    <div class="mb-3">
      <label for="class" class="form-label">Class <span class="text-danger">*</span></label>
      <input type="text" name="class" class="form-control" placeholder="Enter Class" required>
    </div>

    <div class="mb-3">
      <label for="roll_no" class="form-label">Roll No <span class="text-danger">*</span></label>
      <input type="text" name="roll_no" class="form-control" placeholder="Enter Roll No" required>
    </div>

    <div class="d-flex justify-content-between">
      <a href="index.php" class="btn btn-secondary">← Cancel</a>
      <button type="submit" class="btn btn-success">Submit</button>
    </div>
  </form>
</div>

</body>
</html>
