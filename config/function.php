<?php
function checkUser($con){
    if(isset($_COOKIE['cookie'])){
        $cookie=$_COOKIE['cookie'];
        $verify=mysqli_query($con,"SELECT * FROM users WHERE Username='$cookie' || Email='$cookie' LIMIT 1 ");
        if($verify&&mysqli_num_rows($verify)>0){
            $user_data=mysqli_fetch_assoc($verify);
            return $user_data;
        }
    }
    header("Location: ../index.php");
}


function verifyCookie($con){
    if(isset($_COOKIE['cookie'])){
        $cookie=$_COOKIE['cookie'];
        $verify=mysqli_query($con,"SELECT * FROM users WHERE Username='$cookie' || Email='$cookie' LIMIT 1 ");
        if($verify&&mysqli_num_rows($verify)>0){
            $user_data=mysqli_fetch_assoc($verify);
            return $user_data;
        }
    }
}