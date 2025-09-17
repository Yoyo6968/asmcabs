<?php
    session_start();

    if (isset($_SESSION["passenger_id"])) {
        $mysqli = require __DIR__ ."/database.php";

        $sql = "SELECT * FROM passenger
                WHERE id = {$_SESSION["passenger_id"]}";

        $result = $mysqli->query($sql);
        $passenger = $result->fetch_assoc();
    }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASMcabs</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="styles/nav2.css">
    
    <style>
        body {
            background-color: rgb(229, 229, 229);
            overflow: hidden;
        }

        @keyframes LtR {
            from {
                transform: translateX(-100%);
            }

            to {
                transform: translateX(0);
            }
        }

        @keyframes downtotop {
            from {
                transform: translateY(100%);
            }

            to {
                transform: translateY(0);
            }
        }

        .col-md-4 {
            animation: LtR 2s ease forwards;
        }

        .col-md-8 {
            animation: downtotop 1.5s ease forwards;
        }

        .visually-hidden {
            clip: rect(0 0 0 0);
            clip-path: inset(50%);
            height: 1px;
            overflow: hidden;
            position: absolute;
            white-space: nowrap;
            width: 1px;
        }

        .color-picker>fieldset {
            border: 0;
            display: flex;
            gap: 2rem;
            width: fit-content;
            /* background: #fff; */
            padding: 1rem 3rem;
            border-radius: 1rem 1rem 1rem 1rem;
        }

        .color-picker input[type="radio"] {
            appearance: none;
            width: 1rem;
            height: 1rem;
            border: 3px solid var(--radio-color, currentColor);
            border-radius: 50%;
            cursor: pointer;
        }

        .color-picker input[type="radio"]:checked {
            background-color: var(--radio-color);
        }

        .color-picker input[type="radio"]#light {
            --radio-color: white;

        }

        .color-picker input[type="radio"]#dark {
            --radio-color: white;
        }

        .color-picker input[type="radio"]#t3 {
            --radio-color: yellow;
        }

        .color-picker input[type="radio"]#t4 {
            --radio-color: blue;
        }

        :root:has(#dark:checked) {
            body {
                background-color: #272a2c;
                color: white;
            }

            .card {
                background-color: #181a1b;
                color: white;
            }

            .list-group-item {
                background-color: #181a1b;
                color: white;
                border-color: rgb(95, 95, 95);
            }
        }

        :root:has(#t3:checked) {
            body {
                background-color: #6c6e70;
            }

            .card {
                background-color: #7c9a31d2;
                color: white;
            }

            .list-group-item {
                background-color: #ffffff;
                color: white;
                border-color: rgb(173, 35, 35);
            }
        }

        :root:has(#t4:checked) {
            body {
                background-color: #272a2c;
            }

            .card {
                background-color: #181a1b;
                color: white;
            }

            .list-group-item {
                background-color: #181a1b;
                color: white;
                border-color: rgb(95, 95, 95);
            }
        }
    </style>
</head>

<body>
    <nav>
        <ul>
            <li><a href="p-profile.php">ASMcabs</a></li>

            <form class="color-picker" action="">
                <fieldset>
                    <legend class="visually-hidden">Color</legend>

                    <label for="theme" class="visually-hidden">light</label>
                    <input type="radio" name="theme" id="light" checked>

                    <label for="theme" class="visually-hidden">Dark</label>
                    <input type="radio" name="theme" id="dark">

                    <!-- <label for="theme" class="visually-hidden">slow</label>
                    <input type="radio" name="theme" id="t3">

                    <label for="theme" class="visually-hidden">go</label>
                    <input type="radio" name="theme" id="t4"> -->

                </fieldset>
            </form>

            <li onclick="showprofile()"><a href="#"><svg xmlns="http://www.w3.org/2000/svg" height="30"
                        viewBox="0 -960 960 960" width="30">
                        <path
                            d="M234-276q51-39 114-61.5T480-360q69 0 132 22.5T726-276q35-41 54.5-93T800-480q0-133-93.5-226.5T480-800q-133 0-226.5 93.5T160-480q0 59 19.5 111t54.5 93Zm246-164q-59 0-99.5-40.5T340-580q0-59 40.5-99.5T480-720q59 0 99.5 40.5T620-580q0 59-40.5 99.5T480-440Zm0 360q-83 0-156-31.5T197-197q-54-54-85.5-127T80-480q0-83 31.5-156T197-763q54-54 127-85.5T480-880q83 0 156 31.5T763-763q54 54 85.5 127T880-480q0 83-31.5 156T763-197q-54 54-127 85.5T480-80Zm0-80q53 0 100-15.5t86-44.5q-39-29-86-44.5T480-280q-53 0-100 15.5T294-220q39 29 86 44.5T480-160Zm0-360q26 0 43-17t17-43q0-26-17-43t-43-17q-26 0-43 17t-17 43q0 26 17 43t43 17Zm0-60Zm0 360Z"
                            fill="white" />
                    </svg></a></li>
        </ul>

        <ul class="sidebar">
            <li onclick="hideprofile()"><a href="#"><svg xmlns="http://www.w3.org/2000/svg" height="24"
                        viewBox="0 -960 960 960" width="24">
                        <path
                            d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"
                            / fill="white">
                    </svg></a></li>
            <li><a href="#">Ride history</a></li>
            <li><a href="#">Book Now</a></li>
            <li><a href="#">Safety</a></li>
            <li><a href="#">Privacy</a></li>
            <li><a href="logout.php">Log out</a></li>
        </ul>
    </nav>
    <div class="container">

        <main>
            <div class="row">
                <div class="col-md-4">
                    <div class="card mb-3">
                        <div class="card-body text-center">
                            <img src="images/pprofile.png" alt="Profile Picture"
                                class="rounded-circle img-thumbnail w-50 mb-3">

                            <?php if (isset($passenger)) ?>
                            <h3 class="card-title"><?php echo $passenger["name"] ?></h3>
                            <p class="card-text"><?php echo $passenger["email"] ?></p>
                            <p class="card-text"><?php echo $passenger["phone"] ?></p>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Options</h5>
                            <ul class="list-group">
                                <li class="list-group-item"><a href="bookin.php">Book a Cab</a></li>
                                <li class="list-group-item"><a href="#booking-history">Booking History</a></li>
                                <li class="list-group-item"><a href="#account">Documents</a></li>
                                <li class="list-group-item"><a href="forpass.php">Change password</a></li>
                                <li class="list-group-item"><a href="logout.php">Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <section id="booking-history">
                        <h3>Booking History</h3>
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Pickup</th>
                                    <th>Dropoff</th>
                                    <th>Fare</th>
                                    <th>Rating</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </section>
                    <section id="wallet">
                        <h3>Wallet</h3>
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Available Balance</h5>
                                <p class="card-text">₹200</p>
                            </div>
                        </div>
                    </section>
                    
                    <a href="logout.php" class="btn btn-primary">Logut</a>

                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js"></script>
    <script>
        function showprofile() {
            const sidebar = document.querySelector('.sidebar')
            sidebar.style.display = 'flex'
        }

        function hideprofile() {
            const sidebar = document.querySelector('.sidebar')
            sidebar.style.display = 'none'
        }    
    </script>
    <script>
        window.onload = function() {
            if (window.history && window.history.pushState) {
                window.history.pushState(null, null, '');
                window.onpopstate = function(event) {
                    // Reload the current page
                    window.location.reload();
                };
            }
        }
    </script>


</body>

</html>