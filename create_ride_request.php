<?php
$conn = new mysqli("localhost", "root", "", "booking");

$passenger_id = $_POST['passenger_id'];
$source = $_POST['source'];
$destination = $_POST['destination'];

$sql = "INSERT INTO ride_requests (passenger_id, source, destination, status, created_at)
        VALUES ('$passenger_id', '$source', '$destination', 'pending', NOW())";

if ($conn->query($sql)) {
    echo json_encode(["success" => true, "ride_request_id" => $conn->insert_id]);
} else {
    echo json_encode(["success" => false]);
}
$conn->close();
?>
