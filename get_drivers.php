<?php
// Include the database connection
$conn = require __DIR__ . "/database.php";

// Check if the 'mode' parameter is set in the GET request
$start = $_POST['start'];
$end = $_POST['end'];
$rideOption = $_POST['rideOption'];

// Initialize variables to store driver details
$driverName = "";
$driverPhone = "";
$driverLicense = "";

// Prepare SQL query based on ride option
if ($rideOption === 'autorickshaw') {
    $sql = "SELECT name, phone, license FROM driver WHERE vehicle = 'Autorickshaw' ORDER BY RAND() LIMIT 1";
} elseif ($rideOption === 'taxi') {
    $sql = "SELECT name, phone, license FROM driver WHERE vehicle = 'Taxi' ORDER BY RAND() LIMIT 1";
} elseif ($rideOption === 'sedan') {
    $sql = "SELECT name, phone, license FROM driver WHERE vehicle = 'Sedan' ORDER BY RAND() LIMIT 1";
} elseif ($rideOption === 'hatchback') {
    $sql = "SELECT name, phone, license FROM driver WHERE vehicle = 'Hatchback' ORDER BY RAND() LIMIT 1";
} elseif ($rideOption === 'suv') {
    $sql = "SELECT name, phone, license FROM driver WHERE vehicle = 'SUV' ORDER BY RAND() LIMIT 1";
}

// Execute the SQL query only if $sql is set
if (isset($sql) && $sql !== "") {
    $result = $conn->query($sql);

    // Check if any drivers are available for the selected ride option
    if ($result->num_rows > 0) {
        // Fetch the first driver's details
        $row = $result->fetch_assoc();
        $driverName = $row['name'];
        $driverPhone = $row['phone'];
        $driverLicense = $row['license'];

        // Return the driver's details as a JSON response
        echo json_encode(array(
            $driverName,
            $driverPhone,
            $driverLicense
        ));
    } else {
        // If no drivers are available, return a message
        echo "No drivers available";
    }
} else {
    // If $sql is not set, return an error message
    echo "An error occurred. Invalid ride option.";
}

// Close database connection
$conn->close();
?>
