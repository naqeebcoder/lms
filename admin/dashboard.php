<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
adminAuth();
include __DIR__ . '/includes/header.php';

// Fetch counts
$totalTeachers = $pdo->query("SELECT COUNT(*) FROM teachers WHERE is_deleted = 0")->fetchColumn();
$totalStudents = $pdo->query("SELECT COUNT(*) FROM students WHERE is_deleted = 0")->fetchColumn();
$assignedStudents = $pdo->query("SELECT COUNT(DISTINCT student_id) FROM student_teacher")->fetchColumn();
?>

<div class="container py-4">
  <h2 class="fw-bold mb-4 text-center">Welcome to Admin Dashboard</h2>

  <div class="row g-4 mt-4">
    <div class="col-md-4">
      <div class="card text-white bg-primary shadow-sm">
        <div class="card-body text-center">
          <h5 class="card-title"><i class="fas fa-chalkboard-teacher me-2"></i> Total Teachers</h5>
          <h2><?= $totalTeachers ?></h2>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card text-white bg-success shadow-sm">
        <div class="card-body text-center">
          <h5 class="card-title"><i class="fas fa-user-graduate me-2"></i> Total Students</h5>
          <h2><?= $totalStudents ?></h2>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card text-white bg-warning shadow-sm">
        <div class="card-body text-center">
          <h5 class="card-title"><i class="fas fa-user-check me-2"></i> Assigned Students</h5>
          <h2><?= $assignedStudents ?></h2>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
