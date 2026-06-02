<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Donor Finder | Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;500;700;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <span style="color: #2b2d42;">🩸 Blood</span>Link
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="register.php"><b>Register</b></a></li>
                    <li class="nav-item"><a class="nav-link" href="search.php">Find Donor</a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li class="nav-item d-flex align-items-center"><span class="nav-link text-muted">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span></li>
                        <li class="nav-item"><a class="nav-link btn btn-secondary btn-sm text-white ms-2 px-3" href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                        <li class="nav-item"><a class="nav-link btn btn-action btn-sm text-white ms-2 px-3" href="signup.php">Sign Up</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Form Section -->
    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card p-4">
                    <h2 class="text-center mb-4" style="color: var(--primary-color);">Donor Registration</h2>
                    
                    <?php if(!isset($_SESSION['user_id'])): ?>
                        <div class="alert alert-warning text-center">
                            You must <a href="login.php" class="alert-link">Login</a> to register as a donor!
                        </div>
                    <?php else: ?>
                    <p class="text-center text-muted mb-4">Complete the form below to become a registered donor. All fields marked with * are required.</p>
                    
                    <!-- HTML Form posting to PHP -->
                    <form id="registrationForm" action="process.php" method="POST" onsubmit="return validateForm()">
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="fullName" class="form-label">Full Name *</label>
                                <!-- Setting field properties -->
                                <input type="text" class="form-control" id="fullName" name="fullName" placeholder="e.g. John Doe">
                                <div class="invalid-feedback">Please enter your full name.</div>
                            </div>
                            <div class="col-md-6 mt-3 mt-md-0">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="john@example.com">
                                <div class="invalid-feedback">Please enter a valid email address.</div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label d-block">Gender *</label>
                                <!-- Radio buttons for Gender -->
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="genderMale" value="Male" checked>
                                    <label class="form-check-label" for="genderMale">Male</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="genderFemale" value="Female">
                                    <label class="form-check-label" for="genderFemale">Female</label>
                                </div>
                            </div>
                            <div class="col-md-6 mt-3 mt-md-0">
                                <label for="dob" class="form-label">Date of Birth *</label>
                                <input type="date" class="form-control" id="dob" name="dob">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="bloodGroup" class="form-label">Blood Group *</label>
                                <!-- Dropdown Select -->
                                <select class="form-select" id="bloodGroup" name="bloodGroup">
                                    <option value="" selected disabled>Choose...</option>
                                    <option value="A+">A+</option>
                                    <option value="A-">A-</option>
                                    <option value="B+">B+</option>
                                    <option value="B-">B-</option>
                                    <option value="O+">O+</option>
                                    <option value="O-">O-</option>
                                    <option value="AB+">AB+</option>
                                    <option value="AB-">AB-</option>
                                </select>
                            </div>
                            <div class="col-md-6 mt-3 mt-md-0">
                                <label for="city" class="form-label">City *</label>
                                <input type="text" class="form-control" id="city" name="city" placeholder="e.g. New York">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="address" class="form-label">Address (Optional)</label>
                            <!-- Textarea -->
                            <textarea class="form-control" id="address" name="address" rows="3" placeholder="Enter your full street address"></textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-action btn-lg">Register as Donor</button>
                        </div>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <footer class="text-center mt-5">
        <div class="container">
            <p class="footer-text mb-0">&copy; 2024 BloodLink. Designed for Web Programming Assignment.</p>
        </div>
    </footer>

    <!-- Link to JavaScript -->
    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
