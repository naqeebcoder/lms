<!DOCTYPE html>
<html>
<head>
  <title>LMS Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    .card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }
    .role-title {
      font-size: 1.2rem;
      font-weight: bold;
    }
  </style>
</head>
<body class="bg-light">

<div class="container py-5">
  <h2 class="text-center mb-5">Welcome to Learning Management System</h2>
  <div class="row justify-content-center g-4">

    <!-- Admin -->
    <div class="col-md-3">
        <div class="card shadow-sm text-center">
            <div class="py-3">
            <i class="fas fa-user-shield fa-5x text-primary"></i>
            </div>
            <div class="card-body">
            <div class="role-title text-primary mb-3">Admin Account</div>
            <a href="admin/login.php" class="btn btn-primary">Login as Admin</a>
            </div>
        </div>
    </div>


    <!-- Teacher -->
    <div class="col-md-3">
        <div class="card shadow-sm text-center">
            <div class="py-3">
            <i class="fas fa-chalkboard-teacher fa-5x text-success"></i>
            </div>
            <div class="card-body">
            <div class="role-title text-success mb-3">Teacher Account</div>
            <a href="teacher/login.php" class="btn btn-success">Login as Teacher</a>
            </div>
        </div>
    </div>


    <!-- Student -->
    <div class="col-md-3">
        <div class="card shadow-sm text-center">
            <div class="py-3">
            <i class="fas fa-user-graduate fa-5x text-primary"></i>
            </div>
            <div class="card-body">
            <div class="role-title text-primary mb-3">Student Account</div>
            <a href="student/login.php" class="btn btn-primary">Login as Student</a>
            </div>
        </div>
    </div>
  </div>
</div>

</body>
</html>
