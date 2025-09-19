<?php
session_start();
require_once "classes/user.php";
require_once "core/handleForms.php";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <title>Login</title>
</head>
<body class="bg-white min-vh-100 d-flex align-items-center">
    <div class="container">
        <!-- Welcome Banner -->
        <div class="row mb-4">
            <div class="mx-auto">
                <div class="card border-0 shadow-lg bg-gradient mt-5 mb-5">
                    <div class="card-header bg-black text-white py-3 text-center">
                        <h1 class="h3 fs-1 fw-bold mb-2">Attendance System</h1>
                        <p class="small mb-0 opacity-75">
                            Made by: John Carlo Tulin
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Row -->
        <div class="row g-4 align-items-stretch mb-5">

            <!-- Login Form -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg h-100">
                    <div class="card-header bg-black text-white py-4">
                        <h3 class="mb-0 text-center fw-bold">
                            <i class="bi bi-person-circle me-3"></i>
                            Account Login
                        </h3>
                    </div>
                    <div class="card-body p-5 bg-light">
                        <?php if(!empty($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-exclamation-triangle-fill fs-4 me-3 text-dark"></i>
                                    <div>
                                        <strong>Login Failed!</strong><br>
                                        <?php echo $error; ?>
                                    </div>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form method="post">
                            <div class="mb-4">
                                <label class="form-label fw-bold text-black fs-5">
                                    <i class="bi bi-person-badge me-2"></i>Username
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-black text-white">
                                        <i class="bi bi-person"></i>
                                    </span>
                                    <input type="text" class="form-control border-black" name="username" placeholder="Enter your username" required>
                                </div>
                                <div class="form-text text-muted">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Use your registered username
                                </div>
                            </div>

                            <div class="mb-5">
                                <label class="form-label fw-bold text-black fs-5">
                                    <i class="bi bi-shield-lock me-2"></i>Password
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-black text-white">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input type="password" class="form-control border-black" name="password" placeholder="Enter your password" required>
                                </div>
                                <div class="form-text text-muted">
                                    <i class="bi bi-key me-1"></i>
                                    Enter your secure password
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-dark btn-lg py-3 fw-bold shadow" name="login">
                                    <i class="bi bi-box-arrow-in-right me-3"></i>
                                    Login
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Registration Options -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg h-100">
                    <div class="card-header bg-dark text-white py-4">
                        <h3 class="mb-0 text-center fw-bold">
                            <i class="bi bi-person-plus-fill me-3"></i>
                            New User Registration
                        </h3>
                    </div>
                    <div class="card-body p-4 bg-light">
                        <div class="text-center mb-4">
                            <i class="bi bi-person-add display-4 text-dark opacity-75"></i>
                            <p class="lead text-dark mt-3">
                                Don't have an account? Choose your registration type below.
                            </p>
                        </div>

                        <!-- Student Registration -->
                        <div class="card mb-4 border-dark border-2 h-auto">
                            <div class="card-body text-center p-4 bg-white">
                                <i class="bi bi-mortarboard text-dark display-5 mb-3"></i>
                                <h4 class="card-title text-dark fw-bold mb-3">Student Account</h4>
                                <p class="card-text text-dark mb-4">
                                    Register as a student to mark attendance, view your records, and track your academic progress.
                                </p>
                                <div class="mb-3">
                                    <span class="badge bg-dark text-white me-2">
                                        <i class="bi bi-check me-1"></i>Mark Attendance
                                    </span>
                                    <span class="badge bg-dark text-white me-2">
                                        <i class="bi bi-eye me-1"></i>View Records
                                    </span>
                                    <span class="badge bg-dark text-white">
                                        <i class="bi bi-graph-up me-1"></i>Track Progress
                                    </span>
                                </div>
                                <a href="student_registration.php" class="btn btn-dark btn-lg w-100 py-3 fw-bold shadow">
                                    <i class="bi bi-person-plus-fill me-2"></i>Register as Student
                                </a>
                            </div>
                        </div>

                        <!-- Admin Registration -->
                        <div class="card border-dark border-2">
                            <div class="card-body text-center p-4 bg-white">
                                <i class="bi bi-gear-wide-connected text-dark display-5 mb-3"></i>
                                <h4 class="card-title text-dark fw-bold mb-3">Administrator Account</h4>
                                <p class="card-text text-dark mb-4">
                                    Register as an administrator to manage courses, view all attendance records, and control the system.
                                </p>
                                <div class="mb-3">
                                    <span class="badge bg-dark text-white me-2">
                                        <i class="bi bi-gear me-1"></i>Manage Courses
                                    </span>
                                    <span class="badge bg-dark text-white me-2">
                                        <i class="bi bi-eye-fill me-1"></i>View All Records
                                    </span>
                                    <span class="badge bg-dark text-white">
                                        <i class="bi bi-shield-check me-1"></i>System Control
                                    </span>
                                </div>
                                <a href="admin/admin_registration.php" class="btn btn-dark btn-lg w-100 py-3 fw-bold shadow">
                                    <i class="bi bi-shield-plus me-2"></i>Register as Admin
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
