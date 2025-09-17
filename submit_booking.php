<?php
session_start();
$conn = new mysqli("localhost", "root", "", "booking");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get passenger username or ID from session (assuming it's stored)
$passenger_id = $_SESSION['passenger_id'];

$source = $_POST['source'];
$destination = $_POST['destination'];
$rideType = $_POST['rideType'];
$fare = $_POST['fare'];

$sql = "INSERT INTO bookings (passenger_id, source, destination, ride_type, fare, status)
        VALUES ('$passenger_id', '$source', '$destination', '$rideType', '$fare', 'pending')";

if ($conn->query($sql) === TRUE) {
    echo "Booking request sent!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
