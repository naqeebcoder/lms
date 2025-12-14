<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === 'admin' && $password === 'password') {
        $_SESSION['admin'] = true;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid login!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Login</title>
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body>

<div class="container py-5">
  <div class="row justify-content-center">
  <div class="col-md-12">
    <a href="../home.php" class="btn btn btn-primary">Home Page</a>
  </div>
    <div class="col-md-4">
      <div class="card p-4">
        <div class="py-2 mb-2 text-center">
          <i class="fas fa-user-shield fa-5x text-primary"></i>
        </div>
        <h4 class="text-center">Admin Login</h4>
        <form id="adminLoginForm" method="POST">
          <div class="mb-3">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" class="form-control" placeholder="Enter User Name">
          </div>
          <div class="mb-3">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control" placeholder="Enter Password">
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

  $("#adminLoginForm").validate({
    rules: {
      username: {
        required: true,
        minlength: 3
      },
      password: {
        required: true,
        minlength: 5
      }
    },
    messages: {
      username: {
        required: "Please enter your username",
        minlength: "Username must be at least 3 characters"
      },
      password: {
        required: "Please enter your password",
        minlength: "Password must be at least 5 characters"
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
