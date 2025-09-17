<?php 
$sqli = require __DIR__ . "/database.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cab Booking Admin Panel</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
  <link rel="stylesheet" href="styles/nav2.css">
  <style>
    .table-header {
      background-color: #f5f5f5;
    }
  </style>
</head>
<body>
  <nav>
        <ul>
            <li><a href="#">ASMcabs</a></li>
            <li onclick="showprofile()"><a href="#"><svg xmlns="http://www.w3.org/2000/svg" height="24" viewBox="0 -960 960 960" width="24"><path d="M234-276q51-39 114-61.5T480-360q69 0 132 22.5T726-276q35-41 54.5-93T800-480q0-133-93.5-226.5T480-800q-133 0-226.5 93.5T160-480q0 59 19.5 111t54.5 93Zm246-164q-59 0-99.5-40.5T340-580q0-59 40.5-99.5T480-720q59 0 99.5 40.5T620-580q0 59-40.5 99.5T480-440Zm0 360q-83 0-156-31.5T197-197q-54-54-85.5-127T80-480q0-83 31.5-156T197-763q54-54 127-85.5T480-880q83 0 156 31.5T763-763q54 54 85.5 127T880-480q0 83-31.5 156T763-197q-54 54-127 85.5T480-80Zm0-80q53 0 100-15.5t86-44.5q-39-29-86-44.5T480-280q-53 0-100 15.5T294-220q39 29 86 44.5T480-160Zm0-360q26 0 43-17t17-43q0-26-17-43t-43-17q-26 0-43 17t-17 43q0 26 17 43t43 17Zm0-60Zm0 360Z" fill="white"/></svg></a></li>
        </ul>

        <ul class="sidebar">
            <li onclick="hideprofile()"><a href="#"><svg xmlns="http://www.w3.org/2000/svg" height="24" viewBox="0 -960 960 960" width="24"><path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/ fill="white"></svg></a></li>
            <li><a href="#">Ride history</a></li>
            <li><a href="#">Book Now</a></li>
            <li><a href="#">Wallet</a></li>
            <li><a href="#">Settings</a></li>
            <li><a href="#">Log out</a></li>
        </ul>
    </nav>
  <div class="container mt-3">
    <h1>Cab Booking Admin Panel</h1>
    <hr>
    <div class="row">
      <div class="col-md-6">
        <h3>Total Trips</h3>
        <div class="card">
          <div class="card-body">
            <h1 class="display-4">0</h1> </div>
        </div>
      </div>
    </div>
    <hr>
    <h3>Passengers</h3>
    <table class="table table-striped">
      <thead>
        <tr class="table-header">
          <th>#</th>
          <th>Name</th>
          <th>Email</th>
          <th>Phone</th>
        </tr>
      </thead>

      <tbody>
        <?php
            $sql = "SELECT * FROM passenger";
            $result = mysqli_query($mysqli, $sql);
            if ($result){
                while ($row = mysqli_fetch_assoc($result)){
                    $id = $row['id'];
                    $name = $row['name'];
                    $email = $row['email'];
                    $phone = $row['phone'];

                    echo "<tr>
                            <td>$id</td>
                            <td>$name</td>
                            <td>$email</td>
                            <td>$phone</td>
                            ";
                }
            }
            ?>
        </tbody>
    </table>
    <br><br>
    <hr>
    <h3>Manage Drivers</h3>
    <table class="table table-striped">
      <thead>
        <tr class="table-header">
          <th>#</th>
          <th>Name</th>
          <th>Email</th>
          <th>adhaar</th>
          <th>Car Details</th>
          <th>Operations</th>
        </tr>
      </thead>
      <tbody>
        <?php
            $sql = "SELECT * FROM driver";
            $result = mysqli_query($mysqli, $sql);
            if ($result){
                while ($row = mysqli_fetch_assoc($result)){
                    $id = $row['driver_id'];
                    $name = $row['name'];
                    $email = $row['email'];
                    $adhaar = $row['adhaar'];
                    $vehicle = $row['vehicle'];

                    echo "<tr>
                            <td>$id</td>
                            <td>$name</td>
                            <td>$email</td>
                            <td>$adhaar</td>
                            <td>$vehicle</td>
                            <td>
                              <a href='d-del.php?delid=$id'>Remove Driver</a>
                            </td>
                            ";
                }
            }
          ?>
          
      </tbody>

    </table>
  </div>
  <br><br><br><br>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVFbONsGEB4hMNuOp5znI9zGGTX8qrCoFzJKfH1ygJEU1f0yJkxn" crossorigin="anonymous"></script>
</body>
</html>
