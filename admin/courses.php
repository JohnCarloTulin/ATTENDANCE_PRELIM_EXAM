<?php
session_start();
require_once "classloader.php";
require_once __DIR__ . "/../core/handleForms.php";


if(!isset($_SESSION['user']) || $_SESSION['user']['role']!="admin") die("Access denied");


// Fetch courses after handling Add/Delete
$courses = $admin->getCourses();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <title>Admin - Courses</title>
</head>
<body class="bg-white">
    <div class="container py-5">
    <!-- Header -->
    <div class="row mb-5">
        <div class="col">
            <div class="card border-0 shadow-lg text-center">
                <div class="card-header bg-black text-white py-4">
                    <h2 class="mb-1"><i class="bi bi-person-gear me-3"></i>Admin Dashboard</h2>
                    <h5 class="mb-0 opacity-75">Welcome, <?= $_SESSION['user']['username'] ?></h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Course -->
    <div class="row mb-5">
        <div class="mx-auto">
            <div class="card border-0 shadow">
                <div class="card-header bg-dark text-white py-3">
                    <h4 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Add New Course</h4>
                </div>
                <div class="card-body p-4">
                    <form method="post">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark">Course Name</label>
                                <input type="text" class="form-control form-control-lg" name="name" placeholder="Enter course name..." required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-dark">Start Time</label>
                                <input type="time" class="form-control form-control-lg" name="start_time" value="08:00" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-dark">End Time</label>
                                <input type="time" class="form-control form-control-lg" name="end_time" value="09:00" required>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-dark btn-lg w-100" name="add"><i class="bi bi-plus-lg me-2"></i>Add</button>
                            </div>
                        </div>
                    </form>
                    <?php if(isset($successMessage)): ?>
                        <div class="alert alert-dark mt-3"><?= $successMessage ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Existing Courses -->
    <div class="row mb-5">
        <div class="col">
            <div class="card border-0 shadow">
                <div class="card-header bg-black text-white py-3 d-flex justify-content-between align-items-center">
                    <h4 class="mb-0"><i class="bi bi-book me-2"></i>Course Management</h4>
                    <span class="badge bg-white text-dark fs-6"><?= count($courses) ?> courses</span>
                </div>
                <div class="card-body p-0">
                    <?php if(!empty($courses)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-striped mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="py-3">ID</th>
                                        <th class="py-3">Name</th>
                                        <th class="py-3">Start Time</th>
                                        <th class="py-3">End Time</th>
                                        <th class="py-3 text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($courses as $c): ?>
                                    <tr>
                                        <td class="py-3">#<?= $c['id'] ?></td>
                                        <td class="py-3"><?= $c['name'] ?></td>
                                        <td class="py-3"><?= $c['start_time'] ?></td>
                                        <td class="py-3"><?= $c['end_time'] ?></td>
                                        <td class="py-3 text-center">
                                            <a href="edit_course.php?id=<?= $c['id'] ?>" class="btn btn-dark me-2"><i class="bi bi-pencil-square me-1"></i>Edit</a>
                                            <form method="post" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                                <input type="hidden" name="delete_id" value="<?= $c['id'] ?>">
                                                <button type="submit" class="btn btn-dark"><i class="bi bi-trash me-1"></i>Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5 text-dark">
                            <i class="bi bi-inbox display-1 mb-3"></i>
                            <h4>No Courses Available</h4>
                            <p>Add your first course above.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

        <!-- Navigation Section -->
        <div class="row">
            <div class="mx-auto">
                <div class="card border-0 shadow">
                    <div class="card-header bg-black text-white py-3">
                        <h5 class="mb-0 text-center">
                            <i class="bi bi-lightning me-2"></i>Navigation tools
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-grid gap-3 d-md-flex justify-content-center">
                            <a href="view.php" class="btn btn-dark btn-lg">
                                <i class="bi bi-eye me-2"></i>View Attendance Records
                            </a>
                            <a href="excuses.php" class="btn btn-dark btn-lg">
                                <i class="bi bi-eye me-2"></i>View Excuses
                            </a>
                            <a href="../logout.php" class="btn btn-dark btn-lg">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </a>
                        </div>
                        <div class="text-center mt-3">
                            <small class="text-dark">
                                <i class="bi bi-shield-check me-1"></i>
                                Logged in as Administrator
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
