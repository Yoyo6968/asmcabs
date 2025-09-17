<?php

$sqli = require __DIR__ . "/database.php";

if (isset($_GET['delid'])){
    $id = $_GET['delid'];

    $sql = "DELETE FROM driver WHERE driver_id = $id";
    $result = mysqli_query($mysqli, $sql);

    if($result){
        header('location: admin.php');
    } else {
        die("Error");
    }
}
?>




