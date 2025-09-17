<?php
$conn = new mysqli("localhost", "root", "", "booking");

$ride_request_id = $_GET['ride_request_id'];
$sql = "SELECT status FROM ride_requests WHERE id = $ride_request_id";
$result = $conn->query($sql);

if ($row = $result->fetch_assoc()) {
    echo json_encode(["status" => $row['status']]);
} else {
    echo json_encode(["status" => "not_found"]);
}
$conn->close();
?>
