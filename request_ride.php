<?php
session_start();
require 'db.php';

$source = $_POST['start'];
$destination = $_POST['end'];
$passenger_id = $_SESSION['passenger_id']; // Make sure to store this at login

$stmt = $conn->prepare("INSERT INTO ride_requests (passenger_id, source, destination) VALUES (?, ?, ?)");
$stmt->bind_param("iss", $passenger_id, $source, $destination);

if ($stmt->execute()) {
  echo "Ride requested successfully!";
} else {
  echo "Error: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
