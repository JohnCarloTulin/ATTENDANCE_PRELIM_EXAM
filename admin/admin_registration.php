<?php
session_start(); // Start session for handling user data
require_once "../classes/user.php"; // User class for admin handling
require_once __DIR__ . "/../core/handleForms.php"; // Handles form submission

$user = new User(); // Create User object
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <title>Admin Registration</title>
</head>
<body class="bg-white">
    <div class="container py-5">
        
        <!-- Page Header -->
        <div class="row mb-5">
            <div class="col">
                <div class="card border-0 shadow-lg">
                    <div class="card-header bg-black text-white py-4">
                        <div class="text-center">
                            <h2 class="mb-1">
                                <i class="bi bi-shield-plus me-3"></i>
                                Administrator Registration
                            </h2>
                            <h5 class="mb-0 opacity-75">Create Admin Account for System Management</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Registration Form Section -->
        <div class="row mb-5">
            <div class="mx-auto">
                <div class="card border-0 shadow">
                    <div class="card-header bg-dark text-white py-3">
                        <h4 class="mb-0">
                            <i class="bi bi-person-gear me-2"></i>
                            Create Administrator Account
                        </h4>
                    </div>
                    <div class="card-body p-5">

                        <!-- Success Message -->
                        <?php if(!empty($success)): ?>
                            <div class="alert alert-dark d-flex align-items-center" role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                <div><?php echo $success; ?></div>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Error Message -->
                        <?php if(!empty($error)): ?>
                            <div class="alert alert-dark d-flex align-items-center" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <div><?php echo $error; ?></div>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Admin Registration Form -->
                        <form method="post">
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-dark">
                                    <i class="bi bi-person-badge me-2"></i>Administrator Username
                                </label>
                                <input type="text" class="form-control form-control-lg" name="username" placeholder="Choose an admin username" required>
                                <div class="form-text text-dark">
                                    <i class="bi bi-info-circle me-1"></i>
                                    This will be your unique identifier for system administration
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold text-dark">
                                    <i class="bi bi-shield-lock me-2"></i>Administrator Password
                                </label>
                                <input type="password" class="form-control form-control-lg" name="password" placeholder="Create a strong admin password" required>
                                <div class="form-text text-dark">
                                    <i class="bi bi-shield-exclamation me-1"></i>
                                    Use a strong password to secure administrative access
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid mb-4">
                                <button type="submit" class="btn btn-dark btn-lg text-white fw-semibold" name="register">
                                    <i class="bi bi-shield-check me-2"></i>Create Administrator Account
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
                            If you already have an administrator account, you can login directly.
                        </p>
                        <!-- Back to Login Button -->
                        <a href="../index.php" class="btn btn-outline-dark btn-lg">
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
