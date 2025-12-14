<?php
session_start();
require_once '../config/db.php';


if ($_POST) {
    $stmt = $pdo->prepare("SELECT * FROM students WHERE roll_no = ? AND is_deleted = 0");
    $stmt->execute([$_POST['roll_no']]);
    $student = $stmt->fetch();
    if ($student) {
        $_SESSION['student'] = $student['id'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid Roll Number!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Student Login</title>
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  
</head>
<body>
<div class="container py-5">
<div class="col-md-12">
    <a href="../home.php" class="btn btn btn-primary">Home Page</a>
  </div>
  <div class="row justify-content-center">
    <div class="col-md-4">
      <div class="card p-4">
        <div class="py-2 mb-2 text-center">
          <i class="fas fa-user-graduate fa-5x text-primary"></i>
        </div>
        <h4 class="text-center mb-4">Student Login</h4>
        
        <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <form id="studentLoginForm"  method="POST">
          <input type="text" name="roll_no" class="form-control mb-3" placeholder="Roll Number" required>
          <button class="btn btn-primary w-100">Login</button>
        </form>
      </div>
    </div>
  </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>

<!-- JS Validations -->
 
<script>
$(document).ready(function () {
  console.log("jQuery version:", $.fn.jquery); 
  console.log("Validate plugin loaded?", typeof $.fn.validate); 

  $("#studentLoginForm").validate({
    rules: {
      roll_no: {
        required: true,
        minlength: 3
      },
    },
    messages: {
      roll_no: {
        required: "Please enter your roll no",
        minlength: "Username must be at least 3 characters"
      },
    },
    errorClass: 'text-danger',
    errorElement: 'small',
    highlight: function (element) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element) {
      $(element).removeClass('is-invalid');
    }
  });
});
</script>

</body>
</html>