<?php
session_start();
require_once "classloader.php";
require_once __DIR__ . "/../core/handleForms.php";


if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != "admin") {
    die("Access denied");
}

// Fetch courses for dropdown
$courses = $admin->getCourses();

// Default: show all attendance
$attendanceData = $admin->viewFilteredAttendance();

// If redirected after filter submission, use session data once
if (isset($_SESSION['attendanceData'])) {
    $attendanceData = $_SESSION['attendanceData'];
    $course = $_SESSION['selectedCourse'] ?? "";
    $year   = $_SESSION['selectedYear'] ?? "";

    unset($_SESSION['attendanceData'], $_SESSION['selectedCourse'], $_SESSION['selectedYear']);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<title>Admin - View Attendance</title>
</head>
<body class="bg-white">
<div class="container py-5">
    <!-- Header -->
    <div class="row mb-5">
        <div class="col">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-black text-white py-4 text-center">
                    <h2 class="mb-1"><i class="bi bi-eye me-3"></i>Attendance Dashboard</h2>
                    <h5 class="mb-0 opacity-75">View and Filter Student Attendance Records</h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="row mb-5">
        <div class="mx-auto">
            <div class="card border-0 shadow">
                <div class="card-header bg-dark text-white py-3">
                    <h4 class="mb-0"><i class="bi bi-funnel me-2"></i>Filter Attendance Records</h4>
                </div>
                <div class="card-body p-4">
                    <form method="post">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark"><i class="bi bi-book me-2"></i>Select Course</label>
                                <select name="course" class="form-select form-select-lg">
                                    <option value="">All Courses</option>
                                    <?php foreach($courses as $c): ?>
                                        <option value="<?= $c['name'] ?>" <?= (isset($course) && $course==$c['name'])?'selected':'' ?>>
                                            <?= $c['name'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark"><i class="bi bi-calendar-event me-2"></i>Select Year Level</label>
                                <select name="year" class="form-select form-select-lg">
                                    <option value="">All Years</option>
                                    <?php for($i=1;$i<=4;$i++): ?>
                                        <option value="<?= $i ?>" <?= (isset($year) && $year==$i)?'selected':'' ?>>
                                            <?= $i ?><?= ($i==1?'st':($i==2?'nd':($i==3?'rd':'th'))) ?> Year
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-dark btn-lg w-100" name="view">
                                    <i class="bi bi-search me-2"></i>Apply Filter
                                </button>
                            </div>
                        </div>
                        <?php if(isset($course) || isset($year)): ?>
                            <div class="mt-3">
                                <div class="alert alert-secondary">
                                    <i class="bi bi-info-circle me-2"></i>
                                    <strong>Active Filter:</strong>
                                    <?= !empty($course) ? "Course: {$course}" : "All Courses" ?>
                                    <?= (!empty($course) && !empty($year)) ? " | " : "" ?>
                                    <?= !empty($year) ? "Year: {$year}" : "" ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Records -->
    <div class="row mb-5">
        <div class="col">
            <div class="card border-0 shadow">
                <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center">
                    <h4 class="mb-0"><i class="bi bi-clipboard-data me-2"></i>Attendance Records</h4>
                    <span class="badge bg-light text-dark fs-6"><?= count($attendanceData) ?> records</span>
                </div>
                <div class="card-body p-0">
                    <?php if(!empty($attendanceData)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-striped mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="py-3"><i class="bi bi-person me-2"></i>Student</th>
                                        <th class="py-3"><i class="bi bi-book me-2"></i>Course</th>
                                        <th class="py-3"><i class="bi bi-mortarboard me-2"></i>Year</th>
                                        <th class="py-3"><i class="bi bi-calendar-date me-2"></i>Date</th>
                                        <th class="py-3"><i class="bi bi-check-circle me-2"></i>Status</th>
                                        <th class="py-3"><i class="bi bi-clock me-2"></i>Late?</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($attendanceData as $row): ?>
                                        <tr>
                                            <td class="py-3">
                                                <div class="d-flex align-items-center">
                                                    <i class="bi bi-person-circle text-muted me-2"></i>
                                                    <span class="fw-semibold"><?= $row['username'] ?></span>
                                                </div>
                                            </td>
                                            <td class="py-3">
                                                <span class="badge bg-dark"><?= $row['course'] ?></span>
                                            </td>
                                            <td class="py-3">
                                                <span class="badge bg-secondary"><?= $row['year_level'] ?></span>
                                            </td>
                                            <td class="py-3"><i class="bi bi-calendar3 text-muted me-1"></i><?= $row['date'] ?></td>
                                            <td class="py-3">
                                                <span class="badge bg-<?= $row['status'] == 'Present' ? 'dark' : 'secondary' ?>">
                                                    <i class="bi bi-<?= $row['status'] == 'Present' ? 'check-circle' : 'x-circle' ?> me-1"></i>
                                                    <?= $row['status'] ?>
                                                </span>
                                            </td>
                                            <td class="py-3">
                                                <?php if($row['is_late']): ?>
                                                    <span class="badge bg-secondary text-dark"><i class="bi bi-clock-fill me-1"></i>Yes</span>
                                                <?php else: ?>
                                                    <span class="badge bg-dark"><i class="bi bi-check-lg me-1"></i>No</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5 text-dark">
                            <div class="mb-4"><i class="bi bi-clipboard-x display-1"></i></div>
                            <h4 class="mb-3">No Attendance Records Found</h4>
                            <p class="mb-4">No attendance data matches your current filter criteria.</p>
                            <div class="alert alert-secondary mx-auto" style="max-width: 500px;">
                                <i class="bi bi-lightbulb me-2"></i>
                                <strong>Tip:</strong> Try adjusting your filter settings or check if students have submitted attendance.
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Section -->
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card border-0 shadow">
                <div class="card-header bg-black text-white py-3 text-center">
                    <h5 class="mb-0"><i class="bi bi-lightning me-2"></i>Quick Actions</h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-grid gap-3 d-md-flex justify-content-center">
                        <a href="courses.php" class="btn btn-secondary btn-lg"><i class="bi bi-arrow-left me-2"></i>Back to Courses</a>
                        <a href="../logout.php" class="btn btn-dark btn-lg"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
                    </div>
                    <div class="text-center mt-3">
                        <small class="text-muted"><i class="bi bi-shield-check me-1"></i>Logged in as Administrator: <?= $_SESSION['user']['username'] ?></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
