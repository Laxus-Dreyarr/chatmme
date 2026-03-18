<?php
include("../config/connection.php");
if(isset($_POST['email'])){
    $email = $_POST['email'];
    $username = $_POST['username'];
    $pwd = $_POST['pwd'];
    $pwdRepeat = $_POST['pwdRepeat'];
    // CURRENT DATE TIME ZONE
    date_default_timezone_set('Asia/Manila');
    $todays_date=date("Y-m-d h:i:sa");
    $today=strtotime($todays_date);
    $date=date("Y-m-d", $today);
    $time=date("h:i:sa", $today);

    if(empty($email) || empty($username) || empty($pwd) || empty($pwdRepeat)){
        echo '1';
    }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        echo '2';
    }elseif($pwd !== $pwdRepeat){
        echo '3';
    }else{
        $check=mysqli_query($con, "SELECT * FROM users WHERE Email='$email' || Username='$username' LIMIT 1 ");
        if($check&&mysqli_num_rows($check)>0){
            echo '4';
        }else{
            $insert=mysqli_query($con, "INSERT INTO temp_user(Email, Username, Password, Date, Time, image_url, Online, Status) VALUES('$email', '$username', '$pwd', '$date', '$time', 'no', 'false', 0)");
                if($insert){
                    $otp = rand(100000,999999);
                    $_SESSION['otp'] = $otp;
                    $_SESSION['mail'] = $email;
                    require "../Mail/phpmailer/PHPMailerAutoload.php";
                    $mail = new PHPMailer;
    
                    $mail->isSMTP();
                    $mail->Host='smtp.gmail.com';
                    $mail->Port=587;
                    $mail->SMTPAuth=true;
                    $mail->SMTPSecure='tls';
    
                    $mail->Username='vidflex143@gmail.com';
                    $mail->Password='donquixote143';
    
                    $mail->setFrom('vidflex143@gmail.com', 'OTP Verification');
                    $mail->addAddress($_POST["email"]);
    
                    $mail->isHTML(true);
                    $mail->Subject="Your Verification code";
                    $mail->Body="<p>Dear user, </p> <h3>Your OTP code is $otp <br></h3>
                    <br><br>
                    <p>From,</p>
                    <b>Chatmme Community</b>";

                    if(!$mail->send()){
                        echo '6';
                    }else{
                        echo '5';
                    }

                }else{
                    echo '6';
                }
        }
    }
}// END OF ISSET