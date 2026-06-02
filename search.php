<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Donor Finder | Search</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;500;700;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    
    <!-- Internal CSS (meets syllabus requirement) -->
    <style>
        .search-banner {
            background-color: var(--text-dark);
            color: #fff;
            padding: 3rem 0;
            border-radius: var(--radius);
            margin-bottom: 2rem;
            text-align: center;
        }
        .search-banner h2 {
            color: #fff;
        }
        .donor-card {
            border-left: 5px solid var(--primary-color);
            margin-bottom: 1rem;
        }
    </style>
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
                    <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
                    <li class="nav-item"><a class="nav-link active" href="search.php"><b>Find Donor</b></a></li>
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

    <main class="container my-5">
        <div class="search-banner shadow-md">
            <h2>Find a Blood Donor Near You</h2>
            <p>Select a blood group and location to find available donors instantly.</p>
        </div>

        <div class="row mb-5">
            <div class="col-md-8 mx-auto">
                <div class="card p-4">
                    <form id="searchForm" class="row g-3 align-items-end">
                        <div class="col-md-5">
                            <label for="searchBloodGroup" class="form-label">Blood Group</label>
                            <select id="searchBloodGroup" class="form-select">
                                <option value="All" selected>All Groups</option>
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
                        <div class="col-md-5">
                            <label for="searchCity" class="form-label">City</label>
                            <input type="text" id="searchCity" class="form-control" placeholder="e.g. New York">
                        </div>
                        <div class="col-md-2">
                            <!-- This button triggers JS function instead of form submit -->
                            <button type="button" class="btn btn-action w-100" onclick="searchDonors()">Search</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- DOM structure to be updated via JavaScript -->
        <h4 class="mb-3">Search Results</h4>
        <div id="searchResults" class="row">
            <!-- Results will be injected here by script.js -->
        </div>

    </main>

    <footer class="text-center mt-auto py-3 bg-light">
        <div class="container">
            <span class="text-muted">&copy; 2024 BloodLink. Designed for Web Programming Assignment.</span>
        </div>
    </footer>

    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
