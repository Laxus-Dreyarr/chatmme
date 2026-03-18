<?php
// session_start();
include("../config/connection.php");
include("../config/function.php");
$user_data = checkUser($con);
$email=$user_data['Email'];

if(isset($_POST['message'])){
    $message=mysqli_real_escape_string($con,$_POST['message']);
    $email=$user_data['Email'];
    $username=$user_data['Username'];
    $sendTo=$_POST['sendTo'];
    // DATE_TIME
    date_default_timezone_set('Asia/Manila');
    $todays_date=date("Y-m-d h:i:sa");
    $today=strtotime($todays_date);
    $date=date("Y-m-d", $today);
    $time=date("h:i:sa", $today);

    if(empty($message)){
        echo '1';
    }else{
        $insert=mysqli_query($con,"INSERT INTO message(Email, Username, SendTo, SendFrom, MS, Date, Time) VALUES('$email','$username', '$sendTo', '$username', '$message', '$date', '$time') ");
        $notify=mysqli_query($con,"INSERT INTO notification(Username, Email, MessageFrom, SendTo, Message, Date, Time) VALUES('$username', '$email', '$username', '$sendTo', '$message', '$date', '$time') ");
        echo '2';
    }

}// END OF ISSET