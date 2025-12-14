<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
teacherAuth();

$quiz_id = $_GET['quiz_id'];
if ($_POST) {
    $stmt = $pdo->prepare("INSERT INTO questions (quiz_id, question_text, option1, option2, option3, option4, correct_answer)
                           VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $quiz_id,
        $_POST['question_text'],
        $_POST['option1'],
        $_POST['option2'],
        $_POST['option3'],
        $_POST['option4'],
        $_POST['correct_answer']
    ]);
    $success = "Question added!";
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Add Question</title>
  <link href="../../assets/css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="container py-4">
  <h4 class="mb-4">Add Question</h4>

  <?php if (isset($success)): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>

  <form method="POST" class="card p-4 shadow-sm bg-light">
    <input type="hidden" name="quiz_id" value="<?= htmlspecialchars($quiz_id) ?>">

    <div class="mb-3">
      <label for="question_text" class="form-label">Question</label>
      <input type="text" name="question_text" id="question_text" class="form-control" required>
    </div>

    <div class="mb-3">
      <label for="option1" class="form-label">Option 1</label>
      <input type="text" name="option1" id="option1" class="form-control" required>
    </div>

    <div class="mb-3">
      <label for="option2" class="form-label">Option 2</label>
      <input type="text" name="option2" id="option2" class="form-control" required>
    </div>

    <div class="mb-3">
      <label for="option3" class="form-label">Option 3</label>
      <input type="text" name="option3" id="option3" class="form-control" required>
    </div>

    <div class="mb-3">
      <label for="option4" class="form-label">Option 4</label>
      <input type="text" name="option4" id="option4" class="form-control" required>
    </div>

    <div class="mb-3">
      <label for="correct_answer" class="form-label">Correct Answer</label>
      <select name="correct_answer" id="correct_answer" class="form-select" required>
        <option value="1">Option 1</option>
        <option value="2">Option 2</option>
        <option value="3">Option 3</option>
        <option value="4">Option 4</option>
      </select>
    </div>

    <div class="d-flex justify-content-between">
      <a href="index.php" class="btn btn-secondary">← Cancel</a>
      <button type="submit" class="btn btn-success">Add Question</button>
    </div>
  </form>
</div>

</body>
</html>
