<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$Addaccount = &$Page;
?>
<?php
$Page->showMessage();
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="card-title mb-0"><i class="fas fa-user-plus me-2"></i>Create New Account</h4>
                    <small class="opacity-75">Register for job opportunities</small>
                </div>
                <div class="card-body p-4">
                    
                    <!-- SIMPLE FORM - NO CSRF -->
                    <form method="POST" action="" id="registerForm">
                        <!-- Full Name -->
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" class="form-control" id="name" name="name" required 
                                       placeholder="Enter your full name">
                            </div>
                        </div>
                        
                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" class="form-control" id="email" name="email" required 
                                       placeholder="Enter your email address">
                            </div>
                        </div>
                        
                        <!-- Username -->
                        <div class="mb-3">
                            <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user-circle"></i></span>
                                <input type="text" class="form-control" id="username" name="username" required 
                                       placeholder="Choose a username">
                            </div>
                        </div>
                        
                        <!-- Password -->
                        <div class="mb-3">
                            <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="password" name="password" required 
                                       placeholder="Enter password (minimum 8 characters)">
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword(this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        
                        <!-- User Type -->
                        <div class="mb-3">
                            <label for="userlevelid" class="form-label">Register as <span class="text-danger">*</span></label>
                            <select class="form-select" id="userlevelid" name="userlevelid" required>
                                <option value="">Select account type</option>
                                <option value="2">Job Seeker</option>
                                <option value="3">Employer</option>
                            </select>
                        </div>
                        
                        <!-- Active Status -->
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="active" name="active" value="1" checked>
                                <label class="form-check-label" for="active">
                                    <i class="fas fa-check-circle me-1"></i> Active Account
                                </label>
                            </div>
                        </div>
                        
                        <!-- Terms and Conditions -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                                <label class="form-check-label" for="terms">
                                    I agree to the Terms and Conditions
                                </label>
                            </div>
                        </div>
                        
                        <!-- Submit Button -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg" name="action" value="create">
                                <i class="fas fa-user-plus me-2"></i>Create Account
                            </button>
                        </div>
                    </form>
                    
                    <?php
                    // PROCESS FORM SUBMISSION
                    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
                        
                        // Get form data
                        $name = trim($_POST['name'] ?? '');
                        $email = trim($_POST['email'] ?? '');
                        $username = trim($_POST['username'] ?? '');
                        $password = $_POST['password'] ?? '';
                        $userlevelid = $_POST['userlevelid'] ?? '';
                        $active = isset($_POST['active']) ? 1 : 0;
                        $terms = isset($_POST['terms']);
                        
                        // Validation
                        $errors = [];
                        
                        if (empty($name)) $errors[] = "Full Name is required";
                        if (empty($email)) $errors[] = "Email is required";
                        if (empty($username)) $errors[] = "Username is required";
                        if (empty($password)) $errors[] = "Password is required";
                        if (empty($userlevelid)) $errors[] = "User type is required";
                        if (!$terms) $errors[] = "You must agree to terms";
                        
                        if (strlen($password) < 8) $errors[] = "Password must be at least 8 characters";
                        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format";
                        if (!in_array($userlevelid, ['2', '3'])) $errors[] = "Invalid user type selected";
                        
                        if (empty($errors)) {
                            try {
                                // Connect to database directly
                                $conn = new mysqli("localhost", "root", "", "db_pesojps");
                                
                                if ($conn->connect_error) {
                                    throw new Exception("Database connection failed: " . $conn->connect_error);
                                }
                                
                                // Check if username exists
                                $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
                                $stmt->bind_param("s", $username);
                                $stmt->execute();
                                $stmt->bind_result($userCount);
                                $stmt->fetch();
                                $stmt->close();
                                
                                if ($userCount > 0) {
                                    throw new Exception("Username already exists");
                                }
                                
                                // Check if email exists
                                $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
                                $stmt->bind_param("s", $email);
                                $stmt->execute();
                                $stmt->bind_result($emailCount);
                                $stmt->fetch();
                                $stmt->close();
                                
                                if ($emailCount > 0) {
                                    throw new Exception("Email already registered");
                                }
                                
                                // Hash password
                                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                                
                                // Insert into database
                                $currentTime = date('Y-m-d H:i:s');
                                $stmt = $conn->prepare("INSERT INTO users (username, password, name, email, userlevelid, active, created_at, updated_at) 
                                                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                                $stmt->bind_param("ssssiiss", $username, $hashedPassword, $name, $email, $userlevelid, $active, $currentTime, $currentTime);
                                
                                if ($stmt->execute()) {
                                    $newUserId = $conn->insert_id;
                                    
                                    echo '<div class="alert alert-success alert-dismissible fade show mt-3">
                                            <i class="fas fa-check-circle me-2"></i>
                                            <strong>Success!</strong> Account created successfully! User ID: ' . $newUserId . '
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                          </div>';
                                    
                                    echo '<script>
                                    Swal.fire({
                                        icon: "success",
                                        title: "Account Created!",
                                        text: "Account created successfully!",
                                        showConfirmButton: false,
                                        timer: 2000
                                    }).then(() => {
                                        window.location.href = "userslist";
                                    });
                                    </script>';
                                    
                                    // Clear form
                                    echo '<script>
                                    document.getElementById("registerForm").reset();
                                    </script>';
                                    
                                } else {
                                    throw new Exception("Failed to create account: " . $stmt->error);
                                }
                                
                                $stmt->close();
                                $conn->close();
                                
                            } catch (Exception $e) {
                                echo '<div class="alert alert-danger alert-dismissible fade show mt-3">
                                        <i class="fas fa-exclamation-circle me-2"></i>
                                        <strong>Error!</strong> ' . htmlspecialchars($e->getMessage()) . '
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                      </div>';
                            }
                        } else {
                            // Show all errors
                            echo '<div class="alert alert-danger alert-dismissible fade show mt-3">
                                    <i class="fas fa-exclamation-circle me-2"></i>
                                    <strong>Validation Errors:</strong><br>';
                            foreach ($errors as $error) {
                                echo '• ' . htmlspecialchars($error) . '<br>';
                            }
                            echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                  </div>';
                        }
                    }
                    ?>
                    
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 12px;
    border: none;
}

.card-header {
    border-radius: 12px 12px 0 0 !important;
}

.form-control, .form-select {
    border-radius: 8px;
    padding: 12px 15px;
    border: 1px solid #ced4da;
    transition: all 0.3s;
}

.form-control:focus, .form-select:focus {
    border-color: #4e73df;
    box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.25);
}

.btn-lg {
    padding: 14px 28px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 16px;
}

.input-group-text {
    background-color: #f8f9fa;
    border: 1px solid #ced4da;
}
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Toggle password visibility
function togglePassword(btn) {
    const input = btn.parentElement.querySelector('input');
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}

// Client-side validation
$(document).ready(function() {
    $('#registerForm').submit(function(e) {
        const password = $('#password').val();
        const userType = $('#userlevelid').val();
        
        if (password.length < 8) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: 'Password must be at least 8 characters long.'
            });
            return false;
        }
        
        if (!userType) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: 'Please select account type (Job Seeker or Employer).'
            });
            return false;
        }
        
        if (!$('#terms').is(':checked')) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: 'You must agree to the terms and conditions.'
            });
            return false;
        }
        
        return true;
    });
});
</script>
<?= GetDebugMessage() ?>
