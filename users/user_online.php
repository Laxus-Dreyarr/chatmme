<?php
include("../config/connection.php");
include("../config/function.php");
$user_data = checkUser($con);

if(isset($_POST['x'])){
    $x=$_POST['x'];
    $email=$user_data['Email'];
    $update=mysqli_query($con,"UPDATE users SET Online='$x' WHERE Email='$email' ");
    if($update){
        echo '1';
    }
    
}