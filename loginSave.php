<?php
include("config/connection.php");
if(isset($_POST['username'])){
    $username=$_POST['username'];
    $pwd=$_POST['pwd'];

    if(empty($username) || empty($pwd)){
        echo '1';
    }else{
        $verify=mysqli_query($con,"SELECT * FROM users WHERE Email='$username' || Username='$username' LIMIT 1 ");
        if($verify&&mysqli_num_rows($verify)>0){
            $user_data=mysqli_fetch_assoc($verify);
            if($user_data['Password']===$pwd){
                setcookie("cookie", $username, time()+86400*30,"/", null, false, true);
                echo '7';
            }else{
                echo '3';
            }
        }else{
            echo '2';
        }
    }
}// END OF ISSET