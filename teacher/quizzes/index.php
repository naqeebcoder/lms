<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
teacherAuth();

$teacher_id = $_SESSION['teacher'];
$stmt = $pdo->prepare("SELECT * FROM quizzes WHERE teacher_id = ?");
$stmt->execute([$teacher_id]);
$quizzes = $stmt->fetchAll();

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
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Manage Quizzes</h4>
  <a href="create.php" class="btn btn-primary">+ Add Quiz</a>
</div>

<?php if ($message): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <?= htmlspecialchars($message) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>
  
<table id="teachTable" class="table table-bordered table-striped">
<thead class="table-dark">
      <tr>
        <th>Title</th>
        <th>Type</th>
        <th><?= "Deadline / Timer" ?></th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($quizzes as $q): ?>
        <tr>
          <td><?= htmlspecialchars($q['title']) ?></td>
          <td><?= ucfirst($q['quiz_type']) ?></td>
          <td>
            <?php
              if ($q['quiz_type'] === 'timed') {
                  echo $q['timer_minutes'] . ' mins';
              } elseif ($q['quiz_type'] === 'deadline') {
                echo date('d-m-Y / h:i A', strtotime($q['deadline']));

              } else {
                  echo '-';
              }
            ?>
          </td>
          <td>
            <a href="add_questions.php?quiz_id=<?= $q['id'] ?>" class="btn btn-sm btn-success">Add Questions</a>
            <a href="assign_students.php?quiz_id=<?= $q['id'] ?>" class="btn btn-sm btn-warning">Assign Students</a>
          
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<script>
  $(document).ready(function () {
    $('#teachTable').DataTable({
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


