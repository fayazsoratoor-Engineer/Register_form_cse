<?php
$messages = [
    'success' => ['success', 'Registration completed successfully.'],
    'invalid' => ['danger', 'Please check the form details and try again.'],
    'password_mismatch' => ['danger', 'The passwords do not match.'],
    'duplicate' => ['warning', 'That email address is already registered.'],
    'database_error' => ['danger', 'Registration could not be completed right now. Please try again later.'],
];

$status = isset($_GET['status']) && is_string($_GET['status']) ? $_GET['status'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <main class="container registration-container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8 col-xl-7">
                <section class="card registration-card border-0">
                    <div class="card-body p-4 p-md-5">
                        <header class="text-center mb-4">
                            <p class="eyebrow mb-2">WELCOME TO CAMPUS</p>
                            <h1 class="h2 fw-bold mb-2">Student Registration</h1>
                            <p class="text-secondary mb-0">Enter your details to create your student account.</p>
                        </header>

                        <?php if (isset($messages[$status])): ?>
                            <div class="alert alert-<?= htmlspecialchars($messages[$status][0], ENT_QUOTES, 'UTF-8') ?>" role="alert">
                                <?= htmlspecialchars($messages[$status][1], ENT_QUOTES, 'UTF-8') ?>
                            </div>
                        <?php endif; ?>

                        <form id="registration-form" action="register.php" method="post" novalidate>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="full_name" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="full_name" name="full_name"
                                           maxlength="100" autocomplete="name" required>
                                    <div class="invalid-feedback">Please enter your full name.</div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                           maxlength="254" autocomplete="email" required>
                                    <div class="invalid-feedback">Enter a valid email address.</div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="mobile" class="form-label">Mobile Number</label>
                                    <input type="tel" class="form-control" id="mobile" name="mobile"
                                           maxlength="20" autocomplete="tel" pattern="(?=(?:.*[0-9]){7,})[0-9+\(\) \-]{7,20}" required>
                                    <div class="invalid-feedback">Enter a valid mobile number (7-20 digits or common phone symbols).</div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="gender" class="form-label">Gender</label>
                                    <select class="form-select" id="gender" name="gender" required>
                                        <option value="" selected disabled>Select gender</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                        <option value="Other">Other</option>
                                    </select>
                                    <div class="invalid-feedback">Please select a gender.</div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="dob" class="form-label">Date of Birth</label>
                                    <input type="date" class="form-control" id="dob" name="dob" required>
                                    <div class="invalid-feedback">Please enter a valid date of birth.</div>
                                </div>

                                <div class="col-12">
                                    <label for="course" class="form-label">Course</label>
                                    <select class="form-select" id="course" name="course" required>
                                        <option value="" selected disabled>Select course</option>
                                        <option value="CSE">CSE</option>
                                        <option value="ECE">ECE</option>
                                        <option value="Civil">Civil</option>
                                        <option value="Mechanical">Mechanical</option>
                                    </select>
                                    <div class="invalid-feedback">Please select a course.</div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="password" name="password"
                                           minlength="8" autocomplete="new-password" required>
                                    <div class="form-text">Use at least 8 characters.</div>
                                    <div class="invalid-feedback">Choose a password with at least 8 characters.</div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="confirm_password" class="form-label">Confirm Password</label>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password"
                                           minlength="8" autocomplete="new-password" required>
                                    <div class="invalid-feedback">Please enter the same password again.</div>
                                </div>

                                <div class="col-12 d-flex flex-column flex-sm-row gap-2 pt-2">
                                    <button type="submit" class="btn btn-primary flex-grow-1">Register</button>
                                    <button type="reset" class="btn btn-outline-secondary px-sm-4">Reset</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </section>
                <p class="text-center text-secondary small mt-3 mb-0">Your password is securely hashed before it is saved.</p>
            </div>
        </div>
    </main>
    <script src="script.js"></script>
</body>
</html>
