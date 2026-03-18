<?php
include("../../config/connection.php");
include("../../config/function.php");
$user_data = checkUser($con);
$email=$user_data['Email'];
$user=$user_data['Username'];

if(isset($_POST['deleteAll'])){
    $sendTo=$_POST['deleteAll'];

    $search=mysqli_query($con,"SELECT * FROM message WHERE Email = '$email' AND SendTo = '$sendTo' || SendTo = '$user' AND Username = '$sendTo'");
    $result=mysqli_fetch_assoc($search);
    if($result['MS']===null){
        echo '7';
    }else{
    $delete=mysqli_query($con,"DELETE FROM message WHERE Email = '$email' AND SendTo = '$sendTo' || SendTo = '$user' AND Username = '$sendTo'");
    $delete2=mysqli_query($con,"DELETE FROM notification WHERE Email = '$email' AND SendTo = '$sendTo' || SendTo = '$user' AND Username = '$sendTo'");

        if($delete && $delete2){
            echo '1';
        }else{
            echo '2';
        }

    }

    // 
}
