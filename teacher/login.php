<?php
session_start();
require_once '../config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM teachers WHERE email = ? AND is_deleted = 0");
    $stmt->execute([$_POST['email']]);
    $teacher = $stmt->fetch();

    if ($teacher && password_verify($_POST['password'], $teacher['password'])) {
        $_SESSION['teacher'] = $teacher['id'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Teacher Login</title>
  <link href="../assets/css/style.css" rel="stylesheet">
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
      <div class="card p-4 shadow-sm">
      <div class="py-2 mb-2 text-center">
            <i class="fas fa-chalkboard-teacher fa-5x text-success"></i>
      </div>
        <h4 class="text-center">Teacher Login</h4>
        <form id="teacherLoginForm" method="POST">
          <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" name="email" id="email" class="form-control" required placeholder="Enter your email">
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" required placeholder="Enter password">
          </div>

          <button type="submit" class="btn btn-primary w-100">Login</button>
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

  $("#teacherLoginForm").validate({
    rules: {
      email: {
        required: true,
      },
      password: {
        required: true,
        minlength: 6
      }
    },
    messages: {
      email: {
        required: "Please enter your email",
      },
      password: {
        required: "Please enter your password",
        minlength: "Password must be at least 6 characters"
      }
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
