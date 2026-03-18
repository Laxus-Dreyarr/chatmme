<?php
include("../config/connection.php");
include("../config/function.php");
$user_data = checkUser($con);

if(isset($_POST['upload']) && isset($_FILES['myImage'])){
    $username=$user_data['Username'];
    
    $img_name = $_FILES['myImage']['name'];
    $img_size = $_FILES['myImage']['size'];
    $tmp_name = $_FILES['myImage']['tmp_name'];
    $error = $_FILES['myImage']['error'];

    if($error === 0){
        if($img_size > 5025000){
            echo '2';
        }else{

            $img_ex = pathinfo($img_name, PATHINFO_EXTENSION);
            $img_ex_lc = strtolower($img_ex);

            $allowed_exs = array("jpg", "jpeg", "png");

            if(in_array($img_ex_lc, $allowed_exs)){

                $new_img_name = uniqid("IMG-", true).'.'.$img_ex_lc;
                $img_upload_path = 'profile/'.$new_img_name;
                move_uploaded_file($tmp_name, $img_upload_path);

                $sql = "INSERT INTO profile (image_url, Username) VALUES ('$new_img_name', '$username') ";

                $sql2 = "UPDATE users SET image_url = '$new_img_name' WHERE Username = '$username' ";
                mysqli_query($con, $sql2);

                mysqli_query($con, $sql);
                echo '6';
            }else{
                echo '3';
            }


        }

    }else{
        echo '1';
    }

}// END OF ISSET