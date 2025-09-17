<?php
session_start();

// Check if passenger is logged in
if (isset($_SESSION["passenger_id"])) {
    // Retrieve passenger details from the session
    $passengerName = isset($_SESSION["passenger_name"]) ? $_SESSION["passenger_name"] : "Unknown Passenger";
    $startLocation = $_POST["start"] ?? "";
    $endLocation = $_POST["end"] ?? "";
    $price = $_POST["price"] ?? "";

    // You can further process the received data as needed

    // Return the passenger details as a JSON response
    $response = [
        "passengerName" => $passengerName,
        "startLocation" => $startLocation,
        "endLocation" => $endLocation,
        "price" => $price
    ];

    // Send JSON response
    header("Content-Type: application/json");
    echo json_encode($response);
} else {
    // Passenger not logged in
    header("HTTP/1.1 401 Unauthorized");
    echo "Unauthorized access";
}
?>
