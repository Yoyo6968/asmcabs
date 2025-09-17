<?php
session_start();

// 1. Connect to your database
$conn = mysqli_connect("localhost", "root", "", "booking"); // change 'booking' if your DB name is different

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// 2. Get email and password from POST
$email = $_POST['email'];
$password = $_POST['password'];

// 3. Query the database
$sql = "SELECT * FROM passengers WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn, $sql);

// 4. Check if user exists
if (mysqli_num_rows($result) === 1) {
    $user = mysqli_fetch_assoc($result);

    // 5. Save session variables
    $_SESSION['passengers_id'] = $user['id'];
    $_SESSION['passengers_name'] = $user['name'];

    // 6. Redirect to booking page
    header("Location: booking.html");
    exit();
} else {
    // 7. Show error and redirect back to login
    echo "<script>alert('Invalid email or password'); window.location.href='plogin.html';</script>";
}
?>
