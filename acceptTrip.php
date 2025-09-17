<?php
// Include database connection
include('db.php');

// Get the passenger ID (this will be passed from the JavaScript)
$passenger_id = $_POST['passenger_id'];

// Update the passenger status to 'booked'
$sql = "UPDATE passenger SET status='booked' WHERE id=$passenger_id";

if ($conn->query($sql) === TRUE) {
    echo "Trip accepted successfully";
} else {
    echo "Error: " . $conn->error;
}

// Close the connection
$conn->close();
?>
