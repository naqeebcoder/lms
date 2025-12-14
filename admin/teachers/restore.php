<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';

adminAuth();
$pdo->prepare("UPDATE teachers SET is_deleted = 0 WHERE id = ?")->execute([$_GET['id']]);
header("Location: index.php");
