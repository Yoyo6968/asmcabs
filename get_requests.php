<?php
require 'db.php';

$sql = "SELECT rr.id, rr.source, rr.destination, p.name 
        FROM ride_requests rr 
        JOIN passenger p ON rr.passenger_id = p.id 
        WHERE rr.status = 'pending'";

$result = $conn->query($sql);

$requests = [];

while ($row = $result->fetch_assoc()) {
  $requests[] = $row;
}

echo json_encode($requests);
?>
