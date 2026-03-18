<?php
include("config/connection.php");
include("config/function.php");
$user_data = checkUser($con);
$email=$user_data['Email'];

if(isset($_POST['user'])){
    $user=$_POST['user'];
    setcookie("profile", $user, time()+3000);
    echo '1';
    
}