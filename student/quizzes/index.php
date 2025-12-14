<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
studentAuth();

$student_id = $_SESSION['student'];
$quizzes = $pdo->prepare("SELECT q.* FROM quiz_assignments qa
                          JOIN quizzes q ON qa.quiz_id = q.id
                          WHERE qa.student_id = ?");
$quizzes->execute([$student_id]);
$quizzes = $quizzes->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Assigned Quizzes</title>
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

</head>
<body>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="container py-4">
  <h4 class="mb-3">Assigned Quizzes</h4>
  <table id="quizzTable" class="table table-bordered table-striped">
    <thead class="table-dark">
    <tr><th>Title</th><th>Type</th><th>Deadline</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($quizzes as $q): ?>
        <tr>
          <td><?= $q['title'] ?></td>
          <td><?= ucfirst($q['quiz_type']) ?></td>
          <td>
          <?php
            if (!empty($q['deadline'])) {
                echo date('Y-m-d / H:i A', strtotime($q['deadline']));
            } elseif (!empty($q['timer_minutes'])) {
                echo $q['timer_minutes'] . ' mins';
            } else {
                echo '-';
            }
          ?>
        </td>

          <td><a href="attempt.php?quiz_id=<?= $q['id'] ?>" class="btn btn-sm btn-success">Attempt</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>


<script>
  $(document).ready(function () {
    $('#quizzTable').DataTable({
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