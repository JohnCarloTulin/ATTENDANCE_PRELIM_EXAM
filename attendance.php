<?php
session_start();
date_default_timezone_set('Asia/Manila');

require_once "classes/Student.php";
require_once "core/handleForms.php";
require_once "classloader.php";

if($_SESSION['user']['role']!="student") die("Not allowed");

$id = $_SESSION['user']['id'];  

if(isset($_SESSION['successMessage'])){
    echo "<div class='alert alert-success'>{$_SESSION['successMessage']}</div>";
    unset($_SESSION['successMessage']); // clear message after showing
}

// Get history
$history = $s->history($id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <title>Student - Attendance</title>
</head>
<body class="bg-white">
<div class="container py-5">
    <!-- Header -->
    <div class="row mb-5">
        <div class="col">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-black text-white py-4 text-center">
                    <h2 class="mb-1"><i class="bi bi-person-check me-3"></i>Student Dashboard</h2>
                    <h5 class="mb-0 opacity-75">Welcome, <?= $_SESSION['user']['username']?></h5>
                </div>
            </div>
        </div>
    </div>

    <!-- File Attendance -->
    <div class="row mb-5">
        <div class="mx-auto">
            <div class="card border-0 shadow">
                <div class="card-header bg-dark text-white py-3">
                    <h4 class="mb-0"><i class="bi bi-calendar-check me-2"></i>File Your Attendance</h4>
                </div>
                <div class="card-body p-4">
                    <form method="post">
                        <div class="d-grid">
                            <button type="submit" class="btn btn-dark btn-lg" name="file">
                                <i class="bi bi-check-circle me-2"></i>File Attendance
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Excuse Letter Section -->
    <div class="row mb-5">
        <div class="mx-auto">
            <div class="card border-0 shadow">
                <div class="card-header bg-dark text-white py-3">
                    <h4 class="mb-0"><i class="bi bi-envelope-open me-2"></i>Submit Excuse Letter</h4>
                </div>
                <div class="card-body p-4">

                <?php
                if (isset($_SESSION['successMessage'])) {
                    echo "<div class='alert alert-success'>{$_SESSION['successMessage']}</div>";
                    unset($_SESSION['successMessage']); // clear after showing
                }
                ?>

                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Select Date</label>
                            <input type="date" class="form-control" name="attendance_date" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Reason</label>
                            <textarea class="form-control" name="reason" rows="3" placeholder="State your reason..." required></textarea>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-dark btn-lg" name="submit_excuse">
                                <i class="bi bi-send me-2"></i>Submit Excuse Letter
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <!-- Attendance History -->
    <div class="row mb-5">
        <div class="col">
            <div class="card border-0 shadow">
                <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center">
                    <h4 class="mb-0"><i class="bi bi-clock-history me-2"></i>Attendance History</h4>
                    <span class="badge bg-light text-dark fs-6"><?= count($history) ?> records</span>
                </div>
                <div class="card-body p-0">

                    <!-- Table if record exist-->
                    <?php if(!empty($history)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-striped mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="py-3"><i class="bi bi-calendar-date me-2"></i>Date</th>
                                        <th class="py-3"><i class="bi bi-check-circle me-2"></i>Status</th>
                                        <th class="py-3"><i class="bi bi-clock me-2"></i>Late?</th>
                                        <th class="py-3"><i class="bi bi-hourglass-split me-2"></i>Late Duration</th>
                                        <th class="py-3"><i class="bi bi-play-circle me-2"></i>Class Start Time</th>
                                        <th class="py-3"><i class="bi bi-stopwatch me-2"></i>Class End Time</th>
                                        <th class="py-3"><i class="bi bi-stopwatch me-2"></i>Excuse Letter?</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($history as $row): 
                                        $lateDuration = '';
                                        if($row['is_late']){
                                            $start = new DateTime(date('Y-m-d').' '.$row['start_time']);
                                            $filed = new DateTime($row['date']);
                                            $diff = $filed->diff($start);
                                            $lateDuration = $diff->format('%h hours %i minutes %s seconds');
                                        }
                                    ?>
                                    <tr>
                                        <td class="py-3"><?= $row['date'] ?></td>
                                        <td class="py-3">
                                            <?php if($row['status']=='Present'): ?>
                                                <span class="badge bg-dark fs-6"><i class="bi bi-check-circle me-1"></i><?= $row['status'] ?></span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary fs-6"><i class="bi bi-x-circle me-1"></i><?= $row['status'] ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="py-3">
                                            <?php if($row['is_late'] && $row['status']=='Present'): ?>
                                                <span class="badge bg-secondary fs-6"><i class="bi bi-exclamation-triangle me-1"></i>Yes</span>
                                            <?php elseif($row['status']=='Absent'): ?>
                                                <span class="badge bg-secondary fs-6"><i class="bi bi-x-circle me-1"></i>Yes</span>
                                            <?php else: ?>
                                                <span class="badge bg-dark fs-6"><i class="bi bi-check me-1"></i>No</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="py-3"><?= $lateDuration ?></td>
                                        <td class="py-3"><?= $row['start_time'] ?></td>
                                        <td class="py-3"><?= $row['end_time'] ?></td>
                                        <td class="py-3">
                                            <!-- Added excuse table -->
                                            <?php if($row['status']=='Absent'): ?>
                                                <?php
                                                $excuseRow = $s->getExcuseStatus($id, date('Y-m-d', strtotime($row['date'])));
                                                ?>
                                                <?php if($excuseRow): ?>
                                                    <span class="badge bg-<?= $excuseRow['status']=='Approved'?'success':($excuseRow['status']=='Disapproved'?'danger':'secondary') ?>">
                                                        <?= $excuseRow['status'] ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">No Excuse</span>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="badge bg-dark">N/A</span>
                                            <?php endif; ?>
                                        </td>

                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                    <!-- Table if no record exist-->
                    <?php else: ?>
                        <div class="text-center py-5 text-dark">
                            <i class="bi bi-inbox display-1 mb-4"></i>
                            <h4 class="mb-3">No Attendance Records</h4>
                            <p class="mb-4">You haven't filed any attendance yet. Get started by filing your first attendance above.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <div class="row">
        <div class="mx-auto">
            <div class="card border-0 shadow">
                <div class="card-header bg-black text-white py-3 text-center">
                    <h5 class="mb-0"><i class="bi bi-lightning me-2"></i>Navigation tools</h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-grid gap-3">
                        <a href="logout.php" class="btn btn-dark btn-lg"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
                    </div>
                    <div class="text-center mt-3">
                        <small class="text-muted"><i class="bi bi-shield-check me-1"></i>Logged in as Student</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
