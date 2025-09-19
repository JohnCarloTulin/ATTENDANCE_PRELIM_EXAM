<?php
session_start();
require_once "classloader.php";

// Check if the user is admin
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!="admin") die("Access denied");

$id = (int)($_GET['id'] ?? 0);
$courses = $admin->getCourses();
$courseToEdit = null;

foreach($courses as $c){
    if($c['id'] == $id){
        $courseToEdit = $c;
        break;
    }
}
if(!$courseToEdit) die("Course not found.");

if(isset($_POST['update'])){
    $admin->editCourse($id, $_POST['name'], $_POST['start_time'], $_POST['end_time']);
    header("Location: courses.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<title>Edit Course</title>
</head>
<body class="bg-white">
<div class="container py-5">
    <div class="row mb-5">

        <!-- Title -->
        <div class="col">
            <div class="card border-0 shadow-lg text-center">
                <div class="card-header bg-black text-white py-4">
                    <h2 class="mb-1"><i class="bi bi-pencil-square me-3"></i>Edit Course</h2>
                    <h5 class="mb-0 opacity-75">Modify Course Information</h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Sub Title -->
    <div class="row mb-5">
        <div class="mx-auto">
            <div class="card border-0 shadow">
                <div class="card-header bg-dark text-white py-3">
                    <h4 class="mb-0"><i class="bi bi-pencil me-2"></i>Update Course Info</h4>
                </div>
                <div class="card-body p-4">

                    <!-- Input form -->
                    <form method="post">
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-dark">Course Name</label>
                            <input type="text" class="form-control form-control-lg" name="name" value="<?= $courseToEdit['name'] ?>" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-dark">Start Time</label>
                            <input type="time" class="form-control form-control-lg" name="start_time" value="<?= $courseToEdit['start_time'] ?>" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-dark">End Time</label>
                            <input type="time" class="form-control form-control-lg" name="end_time" value="<?= $courseToEdit['end_time'] ?>" required>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                            <button type="submit" class="btn btn-dark btn-lg px-5" name="update"><i class="bi bi-check-circle me-2"></i>Update</button>
                            <a href="courses.php" class="btn btn-secondary btn-lg px-5"><i class="bi bi-x-circle me-2"></i>Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
