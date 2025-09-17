<?php
session_start();

// Check if there's a ride request for the driver
if (isset($_SESSION['ride_request'])) {
    echo json_encode([
        'newRequest' => true,
        'start' => $_SESSION['ride_request']['start'],
        'end' => $_SESSION['ride_request']['end'],
        'passenger_name' => $_SESSION['ride_request']['passenger_name'],
        'price' => $_SESSION['ride_request']['price']
    ]);
} else {
    echo json_encode(['newRequest' => false]);
}
?>
