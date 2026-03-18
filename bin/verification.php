<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Account</title>
</head>
<body>
    <div class="box">
        <form action="#" method="post">
            <h2>Verify Your Account</h2>
            <div class="inputBox">
                <input type="text" id="otp_code" name="otp_code" required>
                <span>OTP Code</span>
                <i></i>
            </div>
            <div class="links">
            </div>
            <input type="submit" id="login" name="verify" value="Verify">
        </form>
    </div>
    
<script src="../javaScript/jquery.js"></script>
<script src="../javaScript/sweetalert.js"></script>
<script>

    let link = document.createElement('link');
    link.type = 'text/css';
    link.rel = 'stylesheet';
    link.href = '../css/verification.css';
    document.querySelector('head').appendChild(link);
</script>
</body>
</html>
<?php 
    include('../config/connection.php');
    if(isset($_POST["verify"])){
        $otp = $_SESSION['otp'];
        $email = $_SESSION['mail'];
        $otp_code = $_POST['otp_code'];

        if($otp != $otp_code){
            ?>
           <script>
               alert("Invalid OTP code");
           </script>
           <?php
        }else{
            mysqli_query($con, "UPDATE temp_user SET Status = 1 WHERE Email = '$email'");
            $search=mysqli_query($con,"SELECT * FROM temp_user WHERE Email='$email' ");
            $data=mysqli_fetch_assoc($search);
            $email=$data['Email'];
            $username=$data['Username'];
            $pwd=$data['Password'];
            $date=$data['Date'];
            $time=$data['Time'];

            $insert=mysqli_query($con, "INSERT INTO users(Email, Username, Password, Date, Time, image_url, Online) VALUES('$email', '$username', '$pwd', '$date', '$time', 'no', 'false')");
            ?>
             <script>
                 alert("Your account has been successfully verified, you may sign in now");
                   window.location.replace("login.php");
             </script>
             <?php
        }

    }

?>