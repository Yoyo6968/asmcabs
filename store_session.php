<?php
// Start the session
session_start();

// Check if data exists in the POST request
if (isset($_POST['startLocation']) && isset($_POST['endLocation']) && isset($_POST['price'])) {
    // Store data in session variables
    $_SESSION['startLocation'] = $_POST['startLocation'];
    $_SESSION['endLocation'] = $_POST['endLocation'];
    $_SESSION['price'] = $_POST['price'];

    // Send success response
    http_response_code(200);
} else {
    // Send error response if data is missing
    http_response_code(400);
    echo "Missing data in the request.";
}
?>
