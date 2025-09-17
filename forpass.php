<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASMcabs</title>
    <script>
        fetch('navbar.html')
            .then(response => response.text())
            .then(data => {
                document.body.insertAdjacentHTML('afterbegin', data);
            });
</script>
<script>
        function ShowSidebar(){
            const sidebar = document.querySelector('.sidebar')
            sidebar.style.display='flex'
        }

        function HideSidebar(){
        const sidebar = document.querySelector('.sidebar')
            sidebar.style.display='none' 
        }    
    </script>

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

        form input[type='email'] {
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
        .main{
            animation: slide-up 0.5s ease-in-out;
        }

        @keyframes slide-up {
        from {
            transform: translateY(100%);
        }
        to {
            transform: translateY(0);
        }
        }

    </style>
    <script>
        function handleSubmit(event) {
            
            var confirmation = confirm("Password reset email has been sent! Click OK to go back to the previous page.");

            if (confirmation) {
                setTimeout(function() {
                    window.history.back();
                }, 3000);
            }
        }
    </script>
<body>
    <div class="main">
    <h2>Reset password</h2>
    <br><br>
        <hr>
    <div class="forpass">
        <form action="forpass-sendreset.php" method="post">
            <label for="email">Enter your Email</label><br>
            <input type="email" name="email" id="email" required placeholder="example@gmail.com"><br>
            <button class="proceed" type="submit" onclick="handleSubmit(event)" >Submit</button>
        </form>
    </div>
    <div class="text">
        <!-- <p align="center">Return to <a href="plogin.php">Login page</a></p> -->
    </div>
</div>
    
</body>
</html>