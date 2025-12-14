<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
include __DIR__ . '/../includes/header.php';
adminAuth();
$id = $_GET['id'];
$t = $pdo->prepare("SELECT * FROM teachers WHERE id = ?");
$t->execute([$id]);
$data = $t->fetch();
if ($_POST) {
    $pdo->prepare("UPDATE teachers SET name = ?, email = ? WHERE id = ?")
        ->execute([$_POST['name'], $_POST['email'], $id]);
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Teacher</title>
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <h2>Edit Teacher</h2>
  <form method="POST" class="card p-4 shadow-sm bg-light">
  
    <div class="mb-3">
      <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
      <input type="text" name="name" value="<?= $data['name'] ?>" class="form-control">
    </div>

    <div class="mb-3">
     <label for="email" class="form-label">Email <span class="text-danger">*</span></label> 
      <input type="email" name="email" value="<?= $data['email'] ?>" class="form-control">
    </div>

    <div class="d-flex justify-content-between">
      <a href="index.php" class="btn btn-secondary">← Cancel</a>
      <button type="submit" class="btn btn-success">Update</button>
    </div>
    
  </form>
</div>
</body>
</html>
