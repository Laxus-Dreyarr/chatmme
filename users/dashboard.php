<?php
session_start();
include("../config/connection.php");
include("../config/function.php");
$user_data = checkUser($con);
$eemmail=$user_data['Email'];
mysqli_query($con,"DELETE FROM temp_user WHERE Email='$eemmail' ");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Dashboard</title>

</head>
<body>
    <div class="header">
        <a href="#" id="dashboard">Dashboard</a>
        <a href="#" id="users" onclick="users()">Users</a>
        <a href="../logout.php" id="logout">Logout</a>
    </div>
    <div class="content">
        <div class="profile" onclick="profile()"> 
            <?php
                if($user_data['image_url']==="no"){
                    ?>
                    <img src="profile/default.jpg" alt="Profile">
                    <?php
                }else{
                    $username = $user_data['Username'];
                    $sql = "SELECT * FROM profile WHERE Username = '$username' ORDER BY id DESC ";
                    $res = mysqli_query($con, $sql);
                    $image = mysqli_fetch_assoc($res);?>
                    <img src="profile/<?=$image['image_url']?>">
                <?php
                }
                ?>
        </div>
        <div class="name">
            <h1><?php echo "".$user_data['Username'] ?></h1>
        </div>
        <div class="box">
            <input id="upload" onclick="upload()" type="submit" value="Change Profile Picture">
            <input id="chat" onclick="chat()" type="submit" value="Chat">
            <input id="notification" onclick="notif()" type="submit" value="Notification">
        </div>
        <div class="null">

        </div>
    </div>

<script src="../javaScript/jquery.js"></script>
<script src="../javaScript/sweetalert.js"></script>
<script>
    $(function(){
        startRefresh();
    });

    function startRefresh(){
        setTimeout(startRefresh, 1000);
        var x = navigator.onLine;

        $.ajax({
            url: 'user_online.php',
            method: 'post',
            data: {x: x},
            success: function(e){
                if(e == 1){
                   
                }
            }
        })
        
    }

    function profile(){
        window.location.replace("profile_view.php");
    }

    function upload(){
        window.location.replace("upload_confirm.php");
    }

    function chat(){
        window.location.replace("chat.php");
    }

    function notif(){
        window.location.replace("notification.php");
    }

    function users(){
        window.location.replace("users.php");
    }

    let link = document.createElement('link');
    link.type = 'text/css';
    link.rel = 'stylesheet';
    link.href = '../css/dashboard.css';
    document.querySelector('head').appendChild(link);
</script>
</body>
</html>