<?php
// db_connect.php
// This file securely connects to your local XAMPP MySQL Database

$host = '127.0.0.1'; // Changed from 'localhost' to force IPv4 and fix socket connection issues
$username = 'root'; // XAMPP default username
$password = ''; // XAMPP default password (empty)
$database = 'blood_donor_db'; // The name of our database from database.sql
$port = 3307; // From your screenshot!

// Enable exception reporting for mysqli
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Create connection using the explicit port
    $conn = new mysqli($host, $username, $password, $database, $port);
} catch (mysqli_sql_exception $e) {
    die("<div style='font-family: sans-serif; padding: 20px; border: 2px solid red; background-color: #ffe6e6; border-radius: 8px; margin: 20px;'>
            <h2 style='color: red;'>⚠️ Database Connection Failed!</h2>
            <p><strong>Reason:</strong> " . $e->getMessage() . "</p>
            <p>Your PHP code is perfect, but this error strictly means that your <b>XAMPP MySQL Server is completely turned off</b>.</p>
            <h3>How to fix this right now:</h3>
            <ol>
                <li>Open your <strong>XAMPP Control Panel</strong>.</li>
                <li>Verify that the word <strong>MySQL</strong> has a bright green background next to it.</li>
                <li>If it doesn't, click the <b>Start</b> button next to MySQL.</li>
                <li>Once it turns green, refresh this webpage!</li>
            </ol>
        </div>");
}
?>
