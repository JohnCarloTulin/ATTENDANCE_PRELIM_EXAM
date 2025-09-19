<?php
// Include required class files
require_once '../classes/database.php'; // Database connection handler
require_once '../classes/user.php';     // User base class
require_once '../classes/admin.php';    // Admin-specific functionality
require_once '../classes/student.php';  // Student-specific functionality

// Create class instances
$user = new User();     
$admin = new Admin();  
$s = new Student();    
?>
