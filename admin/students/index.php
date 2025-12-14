<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
adminAuth();
$students = $pdo->query("SELECT * FROM students")->fetchAll(PDO::FETCH_ASSOC);

$message = '';
if (!empty($_SESSION['success'])) {
  $message = $_SESSION['success'];
  unset($_SESSION['success']);
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Students</title>
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
</head>
<body>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Manage Students</h4>
    <a href="add.php" class="btn btn-primary">+ Add Students</a>
  </div>

  <?php if ($message): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <?= htmlspecialchars($message) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <table id="studentsTable" class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th><th>Name</th><th>Class</th><th>Roll No</th><th>Status</th><th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($students as $s): ?>
        <tr class="<?= $s['is_deleted'] ? 'table-danger' : '' ?>">
          <td><?= $s['id'] ?></td>
          <td><?= $s['name'] ?></td>
          <td><?= $s['class'] ?></td>
          <td><?= $s['roll_no'] ?></td>
          <td><?= $s['is_deleted'] ? 'Deleted' : 'Active' ?></td>
          <td>
            <?php if (!$s['is_deleted']): ?>
              <a href="edit.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
              <a href="delete.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-danger">Delete</a>
            <?php else: ?>
              <a href="restore.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-success">Restore</a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<script>
  $(document).ready(function () {
    $('#studentsTable').DataTable({
      pageLength: 10,
      lengthMenu: [10, 25, 50],
      columnDefs: [
        { orderable: false, targets: -1 } // Disable sorting on Actions column
      ]
    });
  });
</script>

</body>
</html>
