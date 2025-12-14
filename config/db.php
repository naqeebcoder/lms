<?php
$pdo = new PDO("mysql:host=localhost;dbname=lms", "root", "", [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);
