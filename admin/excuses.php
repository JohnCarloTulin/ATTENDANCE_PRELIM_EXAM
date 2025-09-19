<?php
session_start();
require_once __DIR__ . "/../core/handleForms.php";
require_once "classloader.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != "admin") {
    die("Access denied");
}

$courses = $admin->getCourses();

$excuses = $admin->getFilteredExcuses($course ?? "", $year ?? "");

// Use session data if redirected
if (isset($_SESSION['excusesData'])) {
    $excuses = $_SESSION['excusesData'];
    $course = $_SESSION['selectedCourse'] ?? "";
    $year   = $_SESSION['selectedYear'] ?? "";

    unset($_SESSION['excusesData'], $_SESSION['selectedCourse'], $_SESSION['selectedYear']);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excuse Letters</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-white">
<div class="container py-5">

<?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($_SESSION['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>


    <!-- Header -->
    <div class="row mb-5">
        <div class="col">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-black text-white py-4 text-center">
                    <h2 class="mb-1"><i class="bi bi-envelope-paper me-2"></i>Excuse Letters Management</h2>
                    <h5 class="mb-0 opacity-75">Manage and review submitted excuse letters</h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter excuse letter by year and course -->
    <div class="row mb-5">
        <div class="mx-auto">
            <div class="card border-0 shadow">
                <div class="card-header bg-dark text-white py-3">
                    <h4 class="mb-0"><i class="bi bi-funnel me-2"></i>Filter Excuse Letters</h4>
                </div>
                <div class="card-body p-4">
                    <form method="post">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold"><i class="bi bi-book me-2"></i>Select Course</label>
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
                                <label class="form-label fw-semibold"><i class="bi bi-calendar-event me-2"></i>Select Year Level</label>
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


    <!-- Excuse Letters Table -->
    <div class="row mb-5">
        <div class="col">
            <div class="card border-0 shadow">
                <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center">
                    <h4 class="mb-0"><i class="bi bi-journal-text me-2"></i>Submitted Excuse Letters</h4>
                    <span class="badge bg-light text-dark fs-6"><?= count($excuses) ?> total</span>
                </div>
                <div class="card-body p-0">
                    <?php if (!empty($excuses)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-striped mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th><i class="bi bi-person me-1"></i>Student</th>
                                        <th><i class="bi bi-calendar-date me-1"></i>Date</th>
                                        <th><i class="bi bi-chat-left-text me-1"></i>Reason</th>
                                        <th><i class="bi bi-check-circle me-1"></i>Status</th>
                                        <th><i class="bi bi-gear me-1"></i>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($excuses as $e): ?>
                                    <tr>
                                        <td class="py-3"><?= htmlspecialchars($e['username']) ?></td>
                                        <td class="py-3"><?= htmlspecialchars($e['attendance_date']) ?></td>
                                        <td class="py-3"><?= htmlspecialchars($e['reason']) ?></td>
                                        <td class="py-3">
                                            <span class="badge bg-<?= $e['status'] === 'Approved' ? 'success' : ($e['status'] === 'Disapproved' ? 'danger' : 'secondary') ?> fs-6">
                                                <?= htmlspecialchars($e['status']) ?>
                                            </span>
                                        </td>
                                        <td class="py-3">

                                            <?php if ($e['status'] === 'Pending'): ?>
                                                <!-- Approve -->
                                                <form method="post" class="d-inline">
                                                    <input type="hidden" name="excuse_id" value="<?= $e['id'] ?>">
                                                    <button type="submit" class="btn btn-success btn-sm" name="approve_excuse">
                                                        <i class="bi bi-check-lg"></i> Approve
                                                    </button>
                                                </form>

                                                <!-- Disapprove -->
                                                <form method="post" class="d-inline">
                                                    <input type="hidden" name="excuse_id" value="<?= $e['id'] ?>">
                                                    <button type="submit" class="btn btn-danger btn-sm" name="disapprove_excuse">
                                                        <i class="bi bi-x-lg"></i> Disapprove
                                                    </button>
                                                </form>
                                            <?php endif; ?>

                                            <?php if ($e['status'] !== 'Pending'): ?>
                                                <!-- Edit -->
                                                <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $e['id'] ?>">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </button>

                                                <!-- Delete -->
                                                <form method="post" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this excuse letter?');">
                                                    <input type="hidden" name="excuse_id" value="<?= $e['id'] ?>">
                                                    <button type="submit" class="btn btn-outline-danger btn-sm" name="delete_excuse">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>

                                            <!-- Edit Modal -->
                                            <div class="modal fade" id="editModal<?= $e['id'] ?>" tabindex="-1" aria-labelledby="editModalLabel<?= $e['id'] ?>" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <form method="post">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="editModalLabel<?= $e['id'] ?>">Edit Excuse Letter</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">

                                                                <input type="hidden" name="excuse_id" value="<?= $e['id'] ?>">

                                                                <div class="mb-3">
                                                                    <label class="form-label">Date</label>
                                                                    <input type="date" name="attendance_date" class="form-control" value="<?= htmlspecialchars($e['attendance_date']) ?>" required>
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label class="form-label">Status</label>
                                                                    <select name="status" class="form-select" required>
                                                                        <option value="Pending" <?= $e['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                                                                        <option value="Approved" <?= $e['status'] === 'Approved' ? 'selected' : '' ?>>Approved</option>
                                                                        <option value="Disapproved" <?= $e['status'] === 'Disapproved' ? 'selected' : '' ?>>Disapproved</option>
                                                                    </select>
                                                                </div>

                                                                <div class="mb-3">
                                                                        <label class="form-label">Reason</label>
                                                                        <textarea name="reason" class="form-control" rows="3" required><?= htmlspecialchars($e['reason']) ?></textarea>
                                                                </div>

                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" name="edit_excuse" class="btn btn-warning">Save Changes</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5 text-dark">
                            <i class="bi bi-inbox display-1 mb-3"></i>
                            <h4 class="mb-2">No Excuse Letters</h4>
                            <p class="mb-4">There are currently no submitted excuse letters to review.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation / Back Button -->
    <div class="row">
        <div class="mx-auto">
            <div class="card border-0 shadow">
                <div class="card-header bg-black text-white py-3 text-center">
                    <h5 class="mb-0"><i class="bi bi-lightning me-2"></i>Quick Actions</h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-grid gap-3">
                        <a href="../checker.php" class="btn btn-dark btn-lg">
                            <i class="bi bi-arrow-left-circle me-2"></i>Back to Dashboard
                        </a>
                    </div>
                    <div class="text-center mt-3">
                        <small class="text-muted"><i class="bi bi-shield-lock me-1"></i>Logged in as Admin</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
