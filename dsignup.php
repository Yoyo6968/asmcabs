<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $full_name = $_POST['full_name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $adhaar = $_POST['adhaar'];
  $vehicle = $_POST['vehicle'];
  $license = $_POST['license'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $sql = "INSERT INTO drivers (full_name, email, phone, adhaar, vehicle, license, password)
          VALUES ('$full_name', '$email', '$phone', '$adhaar', '$vehicle', '$license', '$password')";

  if ($conn->query($sql) === TRUE) {
    echo "Driver registered!";
  } else {
    echo "Error: " . $conn->error;
  }
}
?>
