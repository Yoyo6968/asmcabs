<?php
$conn = new mysqli("localhost", "root", "", "booking");

$ride_id = $_POST['ride_request_id'];
$sql = "UPDATE ride_requests SET status='booked' WHERE id=$ride_id";

if ($conn->query($sql)) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false]);
}
$conn->close();
?>
