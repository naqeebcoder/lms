<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
include __DIR__ . '/../includes/header.php';
adminAuth();
$pdo->prepare("UPDATE teachers SET is_deleted = 1 WHERE id = ?")->execute([$_GET['id']]);
header("Location: index.php");
