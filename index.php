<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Donor Finder | Home</title>
    <!-- External CSS: Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;500;700;900&display=swap" rel="stylesheet">
    <!-- External CSS: Bootstrap 5 Grid and Components -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- External CSS: Custom Styles (meets syllabus requirement) -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Semantic HTML: Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <!-- Inline CSS (meets syllabus requirement) -->
                <span style="color: #2b2d42;">🩸 Blood</span>Link
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link active" href="index.php"><b>Home</b></a></li>
                    <li class="nav-item"><a class="nav-link" href="register.php"><i>Register</i></a></li>
                    <li class="nav-item"><a class="nav-link" href="search.php"><u>Find Donor</u></a></li>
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

    <!-- Semantic HTML: Main Hero Section -->
    <header class="hero-section">
        <div class="container">
            <h1 class="hero-title">Save a Life, Give Blood</h1>
            <p class="hero-subtitle">Join our community of lifesavers. Find a donor near you or register to become a hero today.</p>
            <div>
                <!-- Hyperlinks -->
                <a href="register.php" class="btn btn-primary-custom me-2">Become a Donor</a>
                <a href="search.php" class="btn btn-outline-light btn-lg" style="border-width: 2px;">Search Donors</a>
            </div>
        </div>
    </header>

    <!-- Bootstrap Grid System & Components -->
    <main class="container my-5">
        <div class="row align-items-center mb-5">
            <div class="col-md-6">
                <!-- Incorporating Image -->
                <img src="https://images.unsplash.com/photo-1579154204601-01588f351e67?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Blood Donation" class="img-fluid rounded shadow-lg">
            </div>
            <div class="col-md-6 mt-4 mt-md-0 pl-md-5">
                <h2 style="color: var(--primary-color);">Why Donate Blood?</h2>
                <p>Blood is the most precious gift that anyone can give to another person &mdash; the gift of life. A decision to donate your blood can save a life, or even several if your blood is separated into its components: red cells, platelets, and plasma.</p>
                <ul>
                    <li><strong>One donation</strong> can save up to three lives.</li>
                    <li>Blood is always needed for emergencies and regular treatments.</li>
                    <li><em>It's a quick, safe, and relatively painless process.</em></li>
                </ul>
            </div>
        </div>

        <!-- Tables and Nested Tables -->
        <h3 class="text-center mb-4">Blood Compatibility Chart</h3>
        <div class="table-responsive">
            <table class="table table-bordered table-custom text-center">
                <thead>
                    <tr>
                        <th>Blood Type</th>
                        <th>Donate Blood To</th>
                        <th>Receive Blood From</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>A+</strong></td>
                        <td>A+, AB+</td>
                        <td>A+, A-, O+, O-</td>
                    </tr>
                    <tr>
                        <td><strong>O+</strong></td>
                        <td>O+, A+, B+, AB+</td>
                        <td>O+, O-</td>
                    </tr>
                    <tr>
                        <td><strong>B+</strong></td>
                        <td>B+, AB+</td>
                        <td>
                            <!-- Nested Table Demonstration -->
                            <table class="table table-sm table-borderless mb-0">
                                <tr><td>B+</td><td>B-</td></tr>
                                <tr><td>O+</td><td>O-</td></tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>AB+</strong></td>
                        <td>AB+ Only</td>
                        <td><strong>Everyone (Universal Recipient)</strong></td>
                    </tr>
                    <tr>
                        <td><strong>O-</strong></td>
                        <td><strong>Everyone (Universal Donor)</strong></td>
                        <td>O- Only</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>

    <!-- Footer -->
    <footer class="text-center">
        <div class="container">
            <p class="footer-text mb-0">&copy; 2024 BloodLink. Designed for Web Programming Assignment.</p>
        </div>
    </footer>

    <!-- Bootstrap JS (for navigation toggle) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
