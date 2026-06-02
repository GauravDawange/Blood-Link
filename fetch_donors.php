<?php
include 'db_connect.php';

header('Content-Type: application/json');

$query = "SELECT full_name as name, blood_group as bloodGroup, city, email as contact FROM donors ORDER BY registered_at DESC";
$result = $conn->query($query);

$donors = array();
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $donors[] = $row;
    }
}

echo json_encode($donors);
$conn->close();
?>
