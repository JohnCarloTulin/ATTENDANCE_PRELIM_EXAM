<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "classloader.php";


// Get logged-in user ID if available
$id = isset($_SESSION['user']['id']) ? $_SESSION['user']['id'] : null;

/* =======================
   LOGIN & REGISTRATION
======================= */
if (isset($_POST['login'])) {
    $u = $user->login($_POST['username'], $_POST['password']);
    if ($u) {
        $_SESSION['user'] = $u;
        header("Location: checker.php");
        exit;
    } else {
        $error = "Invalid credentials!";
    }
}

if (isset($_POST['register'])) {
    try {
        $user->register($_POST['username'], $_POST['password'], 'admin');
        $success = "Admin registered! You can now login.";
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

/* =======================
   FILE ATTENDANCE (PRG)
======================= */
if (isset($_POST['file']) && $id) {
    $s->fileAttendance($id);

    // Store success message in session
    $_SESSION['successMessage'] = "Attendance filed successfully!";

    // Redirect back to attendance page to prevent resubmission
    header("Location: attendance.php");
    exit;
}

/* =======================
   STUDENT SUBMITTING EXCUSE
======================= */
if (isset($_POST['submit_excuse']) && $id) {
    $s->submitExcuse($id, $_POST['attendance_date'], $_POST['reason']);
    $_SESSION['successMessage'] = "Your excuse letter has been submitted and is awaiting admin review.";
    header("Location: attendance.php");
    exit;
}

/* =======================
   COURSE MANAGEMENT
======================= */
if (isset($_POST['add'])) {
    $admin->addCourse($_POST['name'], $_POST['start_time'], $_POST['end_time']);
    $successMessage = "Course added successfully!";
}

if (isset($_POST['delete_id'])) {
    $admin->deleteCourse($_POST['delete_id']);
    header("Location: view.php"); // refresh page after deletion
    exit;
}

/* =======================
   ATTENDANCE FILTER
======================= */
if (isset($_POST['view'])) {
    $course = $_POST['course'] ?? "";
    $year   = $_POST['year'] ?? "";

    if (!empty($course) && !empty($year)) {
        $attendanceData = $admin->viewFilteredAttendance($course, $year);
    } elseif (!empty($course)) {
        $attendanceData = $admin->viewFilteredAttendance($course, null);
    } elseif (!empty($year)) {
        $attendanceData = $admin->viewFilteredAttendance(null, $year);
    } else {
        $attendanceData = $admin->viewFilteredAttendance();
    }

    $_SESSION['attendanceData'] = $attendanceData;
    $_SESSION['selectedCourse'] = $course;
    $_SESSION['selectedYear']   = $year;

    header("Location: view.php");
    exit;
}

/* =======================
   EXCUSE LETTER MANAGEMENT
======================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['approve_excuse'])) {
        $id = intval($_POST['excuse_id']);
        $admin->updateExcuseStatus($id, 'Approved');
        $_SESSION['message'] = "Excuse approved successfully.";
        header("Location: " . strtok($_SERVER["REQUEST_URI"], '?')); // clean redirect
        exit;
    }

    if (isset($_POST['disapprove_excuse'])) {
        $id = intval($_POST['excuse_id']);
        $admin->updateExcuseStatus($id, 'Disapproved');
        $_SESSION['message'] = "Excuse disapproved successfully.";
        header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
        exit;
    }

    if (isset($_POST['delete_excuse'])) {
        $id = intval($_POST['excuse_id']);
        $admin->deleteExcuse($id);
        $_SESSION['message'] = "Excuse deleted successfully.";
        header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
        exit;
    }

    if (isset($_POST['edit_excuse'])) {
        $id     = intval($_POST['excuse_id']);
        $date   = $_POST['attendance_date'] ?? null;
        $reason = $_POST['reason'] ?? null;
        $status = $_POST['status'] ?? 'Pending';
        $admin->editExcuse($id, $date, $reason, $status);
        $_SESSION['message'] = "Excuse updated successfully.";
        header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
        exit;
    }
}

// Handle filter submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['view'])) {
    $course = $_POST['course'] ?? "";
    $year   = $_POST['year'] ?? "";

    $excuses = $admin->getFilteredExcuses($course, $year);

    $_SESSION['excusesData'] = $excuses;
    $_SESSION['selectedCourse'] = $course;
    $_SESSION['selectedYear']   = $year;

    header("Location: excuses.php");
    exit;
}

// Handle filter submission ADDED
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['view'])) {
    $course = $_POST['course'] ?? "";
    $year   = $_POST['year'] ?? "";

    $attendanceData = $admin->viewFilteredAttendance($course, $year);

    $_SESSION['attendanceData']  = $attendanceData;
    $_SESSION['selectedCourse'] = $course;
    $_SESSION['selectedYear']   = $year;

    header("Location: view.php");
    exit;
}


?>
