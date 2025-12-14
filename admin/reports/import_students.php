<?php
require_once '../../vendor/autoload.php';
require_once '../../config/db.php';
// include __DIR__ . '/../includes/header.php'; 


use PhpOffice\PhpSpreadsheet\IOFactory;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['excel'])) {
    $file = $_FILES['excel']['tmp_name'];
    $spreadsheet = IOFactory::load($file);
    $data = $spreadsheet->getActiveSheet()->toArray();

    $pdo->beginTransaction();
    foreach ($data as $index => $row) {
        if ($index == 0) continue; // Skip headers
        [$name, $roll_no, $password, $class] = $row;
        $stmt = $pdo->prepare("INSERT INTO students (name, roll_no, password, class) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $roll_no, $password, $class]);
    }
    $pdo->commit();
    echo "Import successful!";
}
?>

<form method="POST" enctype="multipart/form-data">
  <label>Select Excel File</label>
  <input type="file" name="excel" required>
  <button type="submit">Import</button>
</form>
