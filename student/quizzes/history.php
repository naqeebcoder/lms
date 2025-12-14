<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';

studentAuth();
$student_id = $_SESSION['student'];

$attempts = $pdo->prepare("SELECT qa.*, q.title FROM quiz_attempts qa
                          JOIN quizzes q ON qa.quiz_id = q.id
                          WHERE qa.student_id = ?");
$attempts->execute([$student_id]);
$attempts = $attempts->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Quiz Attempt History</title>
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

</head>
<body>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="container py-4">
  <h4 class="mb-4">Quiz Attempt History</h4>
  <table id="historyTable" class="table table-bordered table-striped">
    <thead class="table-dark">
    <tr><th>Quiz</th><th>Score</th><th>Correct</th><th>Incorrect</th><th>Submitted Date</th></tr></thead>
    <tbody>
      <?php foreach ($attempts as $a): ?>
        <tr>
          <td><?= $a['title'] ?></td>
          <td><?= $a['score'] ?></td>
          <td><?= $a['correct'] ?></td>
          <td><?= $a['incorrect'] ?></td>
          <td><?= date('Y-m-d / h:i A', strtotime($a['submitted_at'])) ?></td>

        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>


<script>
  $(document).ready(function () {
    $('#historyTable').DataTable({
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