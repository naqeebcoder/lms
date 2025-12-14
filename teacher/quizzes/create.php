<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
teacherAuth();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $quiz_type = $_POST['quiz_type'];
    $timer = $quiz_type === 'timed' ? (int) $_POST['timer_minutes'] : null;
    $deadline = $quiz_type === 'deadline' ? $_POST['deadline'] : null;

    // Validation
    if ($quiz_type === 'timed' && !$timer) {
        $error = "Timer (in minutes) is required for a Timed Quiz.";
    } elseif ($quiz_type === 'deadline' && empty($deadline)) {
        $error = "Deadline is required for a Fixed Deadline Quiz.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO quizzes (teacher_id, title, quiz_type, timer_minutes, deadline) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $_SESSION['teacher'],
            $title,
            $quiz_type,
            $timer,
            $deadline
        ]);
        $_SESSION['success'] = "Quizz added successfully!";
         header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Create Quiz</title>
  <link href="../../assets/css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="container py-4">
  <h4 class="mb-4">Create Quiz</h4>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST" class="card p-4 shadow-sm bg-light">
    <div class="mb-3">
      <label for="title" class="form-label">Quiz Title</label>
      <input type="text" name="title" id="title" class="form-control" placeholder="Enter Title" required>
    </div>

    <div class="mb-3">
      <label for="quiz_type" class="form-label">Quiz Type</label>
      <select name="quiz_type" id="quiz_type" class="form-select" onchange="toggleFields()" aria-placeholder="Enter Type" required>
        <option value="timed">Timed Quiz</option>
        <option value="deadline">Fixed Deadline</option>
      </select>
    </div>

    <div class="mb-3" id="timerDiv">
      <label for="timer_minutes" class="form-label">Timer (Minutes)</label>
      <input type="number" name="timer_minutes" id="timer_minutes" placeholder="Enter Time" class="form-control">
    </div>

    <div class="mb-3" id="deadlineDiv" style="display: none;">
      <label for="deadline" class="form-label">Deadline</label>
      <input type="datetime-local" name="deadline" id="deadline" placeholder="Enter Deadline" class="form-control">
    </div>

    <div class="d-flex justify-content-between">
      <a href="index.php" class="btn btn-secondary">← Cancel</a>
      <button type="submit" class="btn btn-success">Submit</button>
    </div>
  </form>
</div>

<script>
  function toggleFields() {
    const type = document.getElementById('quiz_type').value;
    document.getElementById('timerDiv').style.display = (type === 'timed') ? 'block' : 'none';
    document.getElementById('deadlineDiv').style.display = (type === 'deadline') ? 'block' : 'none';
  }
  document.addEventListener('DOMContentLoaded', toggleFields);
</script>

</body>
</html>
