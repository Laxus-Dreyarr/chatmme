<?php
include("config/connection.php");
include("config/function.php");
$user_data = checkUser($con);

$username=$user_data['Username'];
$off="false";
$update=mysqli_query($con,"UPDATE users SET Online='$off' WHERE Username='$username' ");
setcookie("cookie", $username, time()+0,"/", null, false, true);

header("Location: index.php");