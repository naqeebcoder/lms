<!-- Make sure Font Awesome is loaded -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="bg-white text-white p-3 shadow-lg" style="width: 240px; min-height: 100vh;">
  <h4 class="text-center text-dark mb-4">LMS Admin</h4>
  <ul class="nav flex-column">
    <li>
      <a href="/lms/admin/dashboard.php" class="nav-link text-dark active">
        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
      </a>
    </li>
    <li>
      <a href="/lms/admin/teachers/index.php" class="nav-link text-dark">
        <i class="fas fa-chalkboard-teacher me-2"></i> Manage Teachers
      </a>
    </li>
    <li>
      <a href="/lms/admin/students/index.php" class="nav-link text-dark">
        <i class="fas fa-user-graduate me-2"></i> Manage Students
      </a>
    </li>
    <li>
      <a href="/lms/admin/assignments/index.php" class="nav-link text-dark">
        <i class="fas fa-user-plus me-2"></i> Assign Students
      </a>
    </li>
    <li>
      <a href="/lms/admin/reports/index.php" class="nav-link text-dark">
        <i class="fas fa-chart-line me-2"></i> Manage Reports
      </a>
    </li>
    <li>
      <a href="/lms/admin/logout.php" class="nav-link text-danger">
        <i class="fas fa-sign-out-alt me-2"></i> Logout
      </a>
    </li>
  </ul>
</div>
