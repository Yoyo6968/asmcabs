<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $start = $_POST['start'];
    $end = $_POST['end'];
    $passenger_name = $_POST['passenger_name'];
    $price = $_POST['price']; // For example, based on selected ride type

    // Here, save the request to a database or session
    // Assuming we're storing in session for simplicity
    $_SESSION['ride_request'] = [
        'start' => $start,
        'end' => $end,
        'passenger_name' => $passenger_name,
        'price' => $price
    ];

    // Redirect to a page showing "Searching for a driver..."
    header('Location: booking.html');
}
?>
