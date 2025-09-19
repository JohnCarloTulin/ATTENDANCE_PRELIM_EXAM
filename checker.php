<?php
session_start();

// Ensure user is logged in
if (!isset($_SESSION['user'])) {
    die("Login first!");
}

$user = $_SESSION['user'];

// Redirect based on role
if ($user['role'] === "admin") {
    header("Location: admin/courses.php");
} else {
    header("Location: attendance.php");
}
exit;
