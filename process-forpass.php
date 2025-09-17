<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Process form submission
    
    $token = $_POST["token"];
    $token_hash = hash("sha256", $token);

    $mysqli = require __DIR__ ."/database.php";

    $sql = "SELECT * FROM passenger 
            WHERE reset_token_hash =?";

    $stmt = $mysqli->prepare($sql);
    $stmt -> bind_param("s", $token_hash);
    $stmt -> execute();

    $result = $stmt -> get_result();
    $passenger = $result -> fetch_assoc();

    if ($passenger == null){
        die("token not found");
    }

    if (strtotime($passenger["reset_token_expires_at"]) <= time()){
        die("token expired");
    }

    if (strlen($_POST["password"]) <8){
        die("Password must be at least 8 characters");
    }

    if (! preg_match("/[a-z]/i", $_POST["password"])) {
        die("Password must at least contain one letter");
    }

    if (! preg_match("/[0-9]/", $_POST["password"])) {
        die("Password must at least contain one number");
    }

    $password_hash = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $sql = "UPDATE passenger
            SET password_hash =?,
                reset_token_hash = NULL,
                reset_token_expires_at = NULL
            WHERE id =?"; 

    $stmt = $mysqli -> prepare($sql);
    $stmt -> bind_param("ss", $password_hash, $passenger["id"]);

    $stmt -> execute();

    // Redirect to success page to prevent form resubmission
    header("Location: forpassred.html");
    exit; // Ensure no further code is executed after the redirect
}
?>
