<?php

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
adminAuth();

$teachers = $pdo->query("SELECT * FROM teachers")->fetchAll(PDO::FETCH_ASSOC);

$message = '';
if (!empty($_SESSION['success'])) {
  $message = $_SESSION['success'];
  unset($_SESSION['success']);
}

?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Teachers</title>
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
</head>
<body>

<?php include __DIR__ . '/../includes/header.php';?>

<div class="container py-4">
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Manage Teachers</h4>
  <a href="add.php" class="btn btn-primary">+ Add Teacher</a>
</div>

<?php if ($message): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <?= htmlspecialchars($message) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>
  
<table id="teachersTable" class="table table-bordered table-striped">
<thead class="table-dark">
      <tr>
        <th>ID</th><th>Name</th><th>Email</th><th>Created</th><th>Status</th><th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($teachers as $t): ?>
        <tr class="<?= $t['is_deleted'] ? 'table-danger' : '' ?>">
          <td><?= $t['id'] ?></td>
          <td><?= htmlspecialchars($t['name']) ?></td>
          <td><?= htmlspecialchars($t['email']) ?></td>
          <td><?= $t['created_at'] ?></td>
          <td><?= $t['is_deleted'] ? 'Deleted' : 'Active' ?></td>
          <td>
            <?php if (!$t['is_deleted']): ?>
              <a href="edit.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
              <a href="delete.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-danger">Delete</a>
            <?php else: ?>
              <a href="restore.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-success">Restore</a>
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
    $('#teachersTable').DataTable({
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
