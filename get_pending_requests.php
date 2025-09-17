<?php
$conn = new mysqli("localhost", "root", "", "booking");

$sql = "SELECT * FROM ride_requests WHERE status = 'pending' ORDER BY created_at DESC";
$result = $conn->query($sql);

$requests = [];
while ($row = $result->fetch_assoc()) {
    $requests[] = $row;
}

echo json_encode($requests);
$conn->close();
?>
