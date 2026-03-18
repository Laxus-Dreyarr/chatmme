<?php
include("config/connection.php");
include("config/function.php");
$user_data = verifyCookie($con);
if($user_data){
    header("Location: users/dashboard.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CHITCHAT</title>
</head>
<body>
    <!-- HEADER -->
    <div class="header">
        <h2 id="welcome">Be friendly to others</h2>
    </div>
    <!-- HEADER -->

    <div class="content">
        <div class="box1"> 
            <h2 contenteditable="true">ChitChat</h2>
        </div>
    </div>

    <!-- BUTTONS -->
    <div class="container">
        <button id="login" onclick="login()">Login</button>
        <button id="register" onclick="register()">Register</button>
    </div>
    <!-- BUTTONS -->

    <footer>
        <div id="terms">
            <a href="#">Terms and Agreement</a>
        </div>
        <div id="contactUs">
            <a href="#">Contact Our Team</a>
        </div>
        <div id="allrightReserved">
            <a href="#">All Rights Reserved 2022</a>
        </div>
    </footer>

<script src="javaScript/jquery.js"></script>
<script src="javaScript/sweetalert.js"></script>  
<script>
    function login(){
        window.location.href = "bin/login.php";
    }

    function register(){
       window.location.href = "bin/register.php";
    }

    let link = document.createElement('link');
    link.type = 'text/css';
    link.rel = 'stylesheet';
    link.href = 'css/index.css';
    document.querySelector('head').appendChild(link);
</script>
</body>
</html>