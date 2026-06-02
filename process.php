<?php
session_start();
include 'db_connect.php';

// Check if user is logged in before allowing registration
if(!isset($_SESSION['user_id'])) {
    die("You must <a href='login.php'>login</a> before registering as a donor.");
}

/**
 * Handle form submission using POST method.
 */
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Language Fundamentals & Accepting POST Input
    $rawName = $_POST['fullName'] ?? 'Guest';
    $email = $_POST['email'] ?? 'Not provided';
    $gender = $_POST['gender'] ?? 'Not provided';
    $dob = $_POST['dob'] ?? 'Not provided';
    $bloodGroup = $_POST['bloodGroup'] ?? 'Unknown';
    $city = $_POST['city'] ?? 'Unknown';
    $address = $_POST['address'] ?? '';

    // 2. String Manipulation
    // Capitalize the first letter of each word in the name
    $formattedName = ucwords(strtolower($rawName)); 
    // Get the length of the address
    $addressLength = strlen($address);
    // Create a donor ID using substring of name and random number
    $donorID = "BL-" . strtoupper(substr($formattedName, 0, 3)) . "-" . rand(1000, 9999);

    // Decision Making Statement (Check if required fields are present)
    if (empty($rawName) || empty($email) || empty($bloodGroup)) {
        $statusMessage = "<div class='alert alert-danger'>Error: Required fields are missing. Please go back and try again.</div>";
    } else {
        // Insert into Database
        $user_id = $_SESSION['user_id'];
        $stmt = $conn->prepare("INSERT INTO donors (donor_ref, full_name, email, gender, dob, blood_group, city, user_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssi", $donorID, $formattedName, $email, $gender, $dob, $bloodGroup, $city, $user_id);
        
        if($stmt->execute()) {
            $statusMessage = "<div class='alert alert-success'>Success: Donor successfully registered in the database! Welcome to the community!</div>";
        } else {
            // Check for duplicate entry error (e.g. email already registered as donor)
            if ($conn->errno == 1062) {
                 $statusMessage = "<div class='alert alert-warning'>Warning: You are already registered as a donor with this ID or Email.</div>";
            } else {
                 $statusMessage = "<div class='alert alert-danger'>Error saving to database: " . $conn->error . "</div>";
            }
        }
        $stmt->close();
    }
    
    // Arrays for display
    $donorData = [
        "Donor ID" => $donorID,
        "Full Name" => $formattedName,
        "Email Address" => $email,
        "Gender" => $gender,
        "Date of Birth" => $dob,
        "Blood Group" => $bloodGroup,
        "City" => $city,
        "Address length" => $addressLength . " characters"
    ];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Confirmation</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;500;700;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <span style="color: #2b2d42;">🩸 Blood</span>Link
            </a>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
                    <li class="nav-item"><a class="nav-link" href="search.php">Find Donor</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card p-4 shadow-lg border-0" style="border-top: 5px solid var(--primary-color);">
                    <h2 class="text-center mb-4">Registration Confirmation</h2>
                    
                    <?php echo $statusMessage; ?>

                    <?php if (!empty($rawName) && !empty($email) && !empty($bloodGroup)): ?>
                    <h4 class="mb-3">Donor ID Card</h4>
                    
                    <!-- Loop through the array to display data -->
                    <table class="table table-bordered table-striped">
                        <tbody>
                            <?php foreach ($donorData as $key => $value): ?>
                            <tr>
                                <th scope="row" style="width: 30%;"><?php echo htmlspecialchars($key); ?></th>
                                <td><?php echo htmlspecialchars($value); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div class="text-center mt-4">
                        <a href="index.php" class="btn btn-action">Return to Home</a>
                    </div>
                    <?php else: ?>
                    <div class="text-center mt-4">
                        <a href="register.php" class="btn btn-secondary">Go Back</a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</body>
</html>

<?php
} else {
    // If not POST request, redirect back to form
    header("Location: register.html");
    exit();
}
?>
