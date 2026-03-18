<?php
session_start();

include("config/connection.php");
include("config/function.php");

$user_data = checkUser($con);
$email=$user_data['Email'];
$user=$user_data['Username'];

if(isset($_POST['submit'])){
    $username=$_POST['submit'];
    $sendTo=$_POST['submit'];

    $x=mysqli_query($con,"SELECT * FROM users WHERE Username='$username' ");
    $data=mysqli_fetch_assoc($x);
    $_SESSION['Username']=$data['Username'];
    $del=mysqli_query($con,"DELETE FROM notification WHERE Email = '$email' AND SendTo = '$sendTo' || SendTo = '$user' AND Username = '$sendTo'");
    ?>
    <script>
        window.location.replace("users/convo.php");
    </script>
    <?php

}