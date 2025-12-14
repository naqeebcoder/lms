<?php
session_start();
function adminAuth() {

    if (!isset($_SESSION['admin'])) {
        header("Location: login.php");
        exit();
    }
}

function teacherAuth() {
    if (!isset($_SESSION['teacher'])) {
        header("Location: login.php");
        exit();
    }
}

function studentAuth() {
    if (!isset($_SESSION['student'])) {
        header("Location: login.php");
        exit();
    }
}
