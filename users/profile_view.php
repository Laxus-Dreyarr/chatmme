<?php
include("../config/connection.php");
include("../config/function.php");
$user_data = checkUser($con);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visit Profile</title>

</head>
<body>
    <div class="header">
        <a href="dashboard.php" id="dashboard">Dashboard</a>
        <a href="#" id="users" onclick="users()">Users</a>
        <a href="../logout.php" id="logout">Logout</a>
    </div>
    <div class="content">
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


    function users(){
        window.location.replace("users.php");
    }

    let link = document.createElement('link');
    link.type = 'text/css';
    link.rel = 'stylesheet';
    link.href = '../css/profile_view.css';
    document.querySelector('head').appendChild(link);
</script>
</body>
</html>