<?php

$token = $_GET["token"];
$token_hash = hash("sha256", $token);

$mysqli = require __DIR__ ."/database.php";

$sql = "SELECT * FROM passenger 
        WHERE reset_token_hash =?";

$stmt = $mysqli->prepare($sql);
$stmt -> bind_param("s", $token_hash);
$stmt -> execute();

$result = $stmt -> get_result();
$user = $result -> fetch_assoc();

if ($user == null){
    die("token not found");
}

if (strtotime($user["reset_token_expires_at"]) <= time()){
    die("token expired");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASMcabs</title>

    <style>
        body{
            background-color: rgb(21, 21, 21);
            color: white;
            padding: 0%;
            margin: 0%;
            font-family: Verdana, Geneva, Tahoma, sans-serif;
        }

        h1{
            text-align: center;
            margin-top: 2%;
        }

        h2{
            text-align: center;
            margin-top: 3%;
        }

        .forpass{
            display: flex;
            justify-content: center;
            margin-top: 3%;
        }

        .text{
            margin-top:5%;
        }

        .text a{
            color:  rgb(26, 82, 204);
        }

        .proceed{
            display: block;
            margin-top: 5%;
            width: 100%;
            padding: .9rem;
            border-radius: 10px;
            border: none;
            font-weight: bold;
            background-color: rgb(26, 82, 204);
            color: white;
            transition: background-color .5s;
        }
        .proceed:hover{
            background-color: rgba(26, 82, 204, 0.6);
        }

        form input[type='password'] {
            margin-top: 1.5rem;
            display: block;
            width: 15rem;
            box-sizing: border-box;
            border-radius: 8px;
            border: 1px solid #c4c4c4;
            padding: .8rem;
            margin-bottom: 1.2rem;
            font-size: 0.875rem;
        }

    </style>
<body>
    <h2>Change password</h2>
    <br><br>
        <hr>
    <div class="forpass">
        <form action="process-forpass.php" method="post">
            
            <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

            <label for="password">Enter new password</label><br>
            <input type="password" name="password" id="password" required placeholder="atleast 8 characters" minlength="8" ><br>

            <label for="confirmpass">Confirm password</label>
            <input type="password" name="confirmpass" id="confirmpass">

            <button class="proceed" id="submitBtn" type="submit">Submit</button>
        </form>
    </div>
    <!-- <div class="text">
        <p align="center">Return to <a href="plogin.php">Login page</a></p>
    </div> -->
</body>
</html>