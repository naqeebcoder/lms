<?php
if (session_status() === PHP_SESSION_NONE) 
session_start();
require_once __DIR__ . '/../../config/auth.php';
teacherAuth();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Teacher Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="../assets/css/style.css" />
</head>
<body class="d-flex">

<?php include __DIR__ . '/sidebar.php'; ?>
<div class="main-content flex-grow-1">
<?php include __DIR__ . '/navbar.php'; ?>
