<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST['email'];
  $license = $_POST['license'];
  $password = $_POST['password'];

  $sql = "SELECT * FROM drivers WHERE email='$email' AND license='$license'";
  $result = $conn->query($sql);

  if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    if (password_verify($password, $row['password'])) {
      echo "Driver login successful!";
    } else {
      echo "Incorrect password.";
    }
  } else {
    echo "Driver not found.";
  }
}
?>
        