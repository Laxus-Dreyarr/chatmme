<?php
include("../../config/connection.php");
include("../../config/function.php");
$user_data = checkUser($con);
$email=$user_data['Email'];
$user=$user_data['Username'];

if(isset($_POST['username'])){
    $username=$_POST['username'];
    $id=$_POST['id'];

    $delete=mysqli_query($con,"DELETE FROM message WHERE Username = '$username' AND ID='$id' ");
    $delete2=mysqli_query($con,"DELETE FROM notification WHERE Username = '$username'");

    if($delete && $delete2){
        echo '1';
    }else{
        echo '2';
    }

}