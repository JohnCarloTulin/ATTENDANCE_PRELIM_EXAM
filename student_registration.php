<?php
session_start();
require_once "classes/user.php";
require_once "classes/admin.php";

// Fetch courses from DB
$courses = $admin->getCourses();

if(isset($_POST['register'])){
    try {
        $user->register(
            $_POST['username'],
            $_POST['password'],
            'student',
            $_POST['course'],
            $_POST['year']
        );
        $success = "Student registered successfully!";
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <title>Student Registration</title>
</head>
<body class="bg-white">
    <div class="container py-5">
        <!-- Header -->
        <div class="row mb-5">
            <div class="col">
                <div class="card border-0 shadow-lg">
                    <div class="card-header bg-dark text-white py-4">
                        <div class="text-center">
                            <h2 class="mb-1">
                                <i class="bi bi-mortarboard me-3"></i>
                                Student Registration
                            </h2>
                            <h5 class="mb-0 opacity-75">Join the Attendance System</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Registration Form -->
        <div class="row mb-5">
            <div class="mx-auto">
                <div class="card border-0 shadow">
                    <div class="card-header bg-black text-white py-3">
                        <h4 class="mb-0">
                            <i class="bi bi-person-plus me-2"></i>
                            Create Student Account
                        </h4>
                    </div>
                    <div class="card-body p-5">
                        <?php if(!empty($success)): ?>
                            <div class="alert alert-dark d-flex align-items-center" role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                <div><?php echo $success; ?></div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if(!empty($error)): ?>
                            <div class="alert alert-dark d-flex align-items-center" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <div><?php echo $error; ?></div>
                            </div>
                        <?php endif; ?>
                        
                        <form method="post">
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-dark">
                                    <i class="bi bi-person me-2"></i>Username
                                </label>
                                <input type="text" class="form-control form-control-lg" name="username" placeholder="Choose a unique username" required>
                                <div class="form-text text-dark">
                                    <i class="bi bi-info-circle me-1"></i>
                                    This will be used to log into the system
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold text-dark">
                                    <i class="bi bi-lock me-2"></i>Password
                                </label>
                                <input type="password" class="form-control form-control-lg" name="password" placeholder="Create a secure password" required>
                                <div class="form-text text-dark">
                                    <i class="bi bi-shield-check me-1"></i>
                                    Choose a strong password for account security
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold text-dark">
                                    <i class="bi bi-book me-2"></i>Course
                                </label>
                                <select name="course" class="form-select form-select-lg" required>
                                    <option value="">Select Your Course</option>
                                    <?php foreach($courses as $c): ?>
                                        <option value="<?= $c['name'] ?>"><?= $c['name'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="form-text text-dark">
                                    <i class="bi bi-lightbulb me-1"></i>
                                    Choose the course you are enrolled in
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold text-dark">
                                    <i class="bi bi-calendar-event me-2"></i>Year Level
                                </label>
                                <select name="year" class="form-select form-select-lg" required>
                                    <option value="">Select Your Year Level</option>
                                    <option value="1">1st Year</option>
                                    <option value="2">2nd Year</option>
                                    <option value="3">3rd Year</option>
                                    <option value="4">4th Year</option>
                                </select>
                                <div class="form-text text-dark">
                                    <i class="bi bi-mortarboard me-1"></i>
                                    Select your current academic year level
                                </div>
                            </div>

                            <div class="d-grid mb-4">
                                <button type="submit" class="btn btn-dark btn-lg" name="register">
                                    <i class="bi bi-person-check me-2"></i>Create Student Account
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation Section -->
        <div class="row">
            <div class="col-lg-6 mx-auto">
                <div class="card border-0 shadow">
                    <div class="card-header bg-black text-white py-3">
                        <h5 class="mb-0 text-center">
                            <i class="bi bi-arrow-left-circle me-2"></i>Already Have an Account?
                        </h5>
                    </div>
                    <div class="card-body text-center p-4">
                        <p class="text-dark mb-3">
                            <i class="bi bi-person-check me-2"></i>
                            If you already have a student account, you can login directly.
                        </p>
                        <a href="index.php" class="btn btn-outline-dark btn-lg">
                            <i class="bi bi-box-arrow-in-left me-2"></i>Back to Login
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
