
<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
adminAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $stmt = $pdo->prepare("INSERT INTO teachers (name, email, password, created_at) VALUES (?, ?, ?, NOW())");
  $stmt->execute([$name, $email, $password]);
  $_SESSION['success'] = "Teacher added successfully!";
  header("Location: index.php");
}
?>

<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="container">
  <h4 class="mb-4">Add New Teacher</h4>

  <form method="POST" class="card p-4 shadow-sm bg-light">
    <div class="mb-3">
    <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
      <input type="text" name="name" id="name" class="form-control" placeholder="Enter Full Name" required>
    </div>

    <div class="mb-3">
      <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
      <input type="email" name="email" id="email" class="form-control" placeholder="Enter Email" required>
    </div>

    <div class="mb-3">
      <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
      <input type="password" name="password" id="password" class="form-control" placeholder="Enter Password" required>
    </div>

    <div class="d-flex justify-content-between">
      <a href="index.php" class="btn btn-secondary">← Cancel</a>
      <button type="submit" class="btn btn-success">Submit</button>
    </div>
  </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?> 
