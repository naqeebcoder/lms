<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
studentAuth();

$quiz_id = $_GET['quiz_id'];
$student_id = $_SESSION['student'];

$quiz = $pdo->prepare("SELECT * FROM quizzes WHERE id = ?");
$quiz->execute([$quiz_id]);
$quiz = $quiz->fetch();

if ($quiz['quiz_type'] === 'deadline' && date('Y-m-d H:i:s') > $quiz['deadline']) {
  echo "<div class='alert alert-danger text-center'>This quiz has expired.</div>";
  exit;
}


$questions = $pdo->prepare("SELECT * FROM questions WHERE quiz_id = ?");
$questions->execute([$quiz_id]);
$questions = $questions->fetchAll();

if ($_POST) {
  $correct = 0;
  foreach ($questions as $q) {
      $ans = $_POST['q_' . $q['id']];
      $isCorrect = $ans == $q['correct_answer'] ? 1 : 0;
      if ($isCorrect) $correct++;
  }

  // First insert the attempt and get the attempt_id
  $stmt = $pdo->prepare("INSERT INTO quiz_attempts (quiz_id, student_id, score, correct, incorrect, started_at, submitted_at)
                         VALUES (?, ?, ?, ?, ?, NOW(), NOW())");
  $stmt->execute([$quiz_id, $student_id, $correct, $correct, count($questions) - $correct]);
  $attempt_id = $pdo->lastInsertId();

  // Now store individual answers
  foreach ($questions as $q) {
      $ans = $_POST['q_' . $q['id']];
      $isCorrect = $ans == $q['correct_answer'] ? 1 : 0;

      $stmt = $pdo->prepare("INSERT INTO quiz_answers (attempt_id, question_id, selected_option, is_correct)
                            VALUES (?, ?, ?, ?)");
      $stmt->execute([$attempt_id, $q['id'], $ans, $isCorrect]);
  }

  header("Location: history.php");
  exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Attempt Quiz</title>
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <?php if ($quiz['quiz_type'] === 'timed'): ?>
  <script>
    let minutes = <?= (int)$quiz['timer_minutes'] ?>;
    let seconds = 0;

    function updateTimer() {
      const el = document.getElementById("timer");
      if (!el) return;

      if (minutes === 0 && seconds === 0) {
        alert("Time's up! Submitting your quiz...");
        document.getElementById("quizForm").submit();
        return;
      }

      if (seconds === 0) {
        minutes--;
        seconds = 59;
      } else {
        seconds--;
      }

      el.textContent = `${minutes}m ${seconds}s`;
    }

    document.addEventListener("DOMContentLoaded", () => {
      setInterval(updateTimer, 1000);
    });
  </script>
  <?php endif; ?>
</head>
<body>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="container py-5">
  <div class="card shadow-sm">
    <div class="card-body">
      <h2 class="mb-4 text-center text-primary">Quiz Title: <?= htmlspecialchars($quiz['title']) ?></h2>

      <?php if ($quiz['quiz_type'] === 'timed' || $quiz['quiz_type'] === 'deadline'): ?>
        <div class="alert alert-warning text-center fw-bold">
          Time Remaining: <span id="timer">Loading...</span>
        </div>
      <?php endif; ?>

      <form method="POST" id="quizForm">
        <?php foreach ($questions as $index => $q): ?>
          <div class="mb-4 border rounded p-3">
            <h5 class="mb-3">
              <?= ($index + 1) ?>. <?= htmlspecialchars($q['question_text']) ?>
            </h5>
            <div class="row row-cols-1 row-cols-md-2 g-2">
              <?php for ($i = 1; $i <= 4; $i++): ?>
                <div class="col">
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="q_<?= $q['id'] ?>" value="<?= $i ?>" id="q<?= $q['id'] ?>_<?= $i ?>" required>
                    <label class="form-check-label" for="q<?= $q['id'] ?>_<?= $i ?>">
                      <?= htmlspecialchars($q['option' . $i]) ?>
                    </label>
                  </div>
                </div>
              <?php endfor; ?>
            </div>
          </div>
        <?php endforeach; ?>

        <div class="text-center">
          <button type="submit" class="btn btn-primary px-5">Submit Quiz</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php if ($quiz['quiz_type'] === 'timed' || $quiz['quiz_type'] === 'deadline'): ?>
<script>
  const timerDisplay = document.getElementById("timer");
  let time;

  <?php if ($quiz['quiz_type'] === 'timed'): ?>
    time = <?= (int)$quiz['timer_minutes'] ?> * 60; // convert minutes to seconds
  <?php elseif ($quiz['quiz_type'] === 'deadline'): ?>
    const deadline = new Date("<?= date('Y-m-d H:i:s', strtotime($quiz['deadline'])) ?>").getTime();
    const now = new Date().getTime();
    time = Math.floor((deadline - now) / 1000); // seconds remaining
  <?php endif; ?>

  const countdown = setInterval(() => {
    if (time < 0) {
      clearInterval(countdown);
      alert("⏰ Time is up! Submitting your quiz.");
      document.getElementById("quizForm").submit();
    } else {
      const minutes = Math.floor(time / 60);
      const seconds = time % 60;
      timerDisplay.textContent = `${minutes}m ${seconds.toString().padStart(2, '0')}s`;
      time--;
    }
  }, 1000);
</script>
<?php endif; ?>


</body>
</html>
