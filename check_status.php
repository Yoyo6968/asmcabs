<?php
session_start();
require 'db.php';

$passenger_id = $_SESSION['passenger_id'];

$sql = "SELECT status, driver_id FROM ride_requests WHERE passenger_id=? ORDER BY created_at DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $passenger_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
  echo json_encode($row);
} else {
  echo json_encode(["status" => "no_request"]);
}
?>
