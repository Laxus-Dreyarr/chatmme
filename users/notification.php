<?php
session_start();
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
    <title>Notification</title>

</head>
<body>
    <div class="header">
        <a href="dashboard.php" id="dashboard">Dashboard</a>
        <a href="#" id="users" onclick="users()">Users</a>
        <a href="../logout.php" id="logout">Logout</a>
    </div>
    <?php
    $username=$user_data['Username'];
    $check=mysqli_query($con,"SELECT * FROM notification WHERE SendTo='$username' AND MessageFrom!='$username' ");
        if($check&&mysqli_num_rows($check)>0){
            while($data=mysqli_fetch_assoc($check)){
                ?>
                <div class="body">
                    <div class="card">
                        <?php
                        $other=$data['Username'];
                        $a=mysqli_query($con,"SELECT * FROM users WHERE Username='$other' ");
                        $verify=mysqli_fetch_assoc($a);
                        $otherUser=$verify['Username'];
                        if($verify['image_url']==="no"){
                        ?>
                            <img id="profile" src="profile/default.jpg" alt="Profile">
                            <form action="../notify_form.php" method="post">
                                <input type="submit" id="otherUser" name="submit" value="<?php echo "".$otherUser ?>">
                            </form>
                        <?php
                            if($verify['Online']==="false"){
                            ?>
                                <h4>⚪ Offline</h4>
                            <?php
                            }else{
                            ?>
                                <h4>🟢 Active Now</h4>
                            <?php
                            }
                            ?>
                            <h4 id="notify">New message has arrive</h4>
                            <?php
                        }else{
                        ?>
                            <img id="profile" src="profile/<?=$verify['image_url']?>">
                            <form action="../notify_form.php" method="post">
                                <input type="submit" id="otherUser" name="submit" value="<?php echo "".$otherUser ?>">
                            </form>
                        <?php
                            if($verify['Online']==="false"){
                            ?>
                                <h4>⚪ Offline</h4>
                            <?php
                            }else{
                            ?>
                                <h4>🟢 Active Now</h4>
                            <?php
                            }
                            ?>
                                <h4 id="notify">New message has arrive</h4>
                            <?php
            
                        }
                        ?>
                    </div>
                </div>
                <?php
            }// END OF WHILE LOOP
            
        }else{
            ?>
            <div class="body2">
                <h1>There is no message for you right now!</h1>
            </div>
            <?php
        }
    
    
    ?>
    <!-- <div class="body">
        <div class="card">
            <img src="profile/pic.jpg" alt="Profile">
            <h3>Larcsifferr</h3>
            <h4>🟢 Active now</h4>
            <h4 id="notify">6 new messages</h4>
            <h4 id="delete">delete</h4>
        </div>
    </div> -->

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
    link.href = '../css/notification.css';
    document.querySelector('head').appendChild(link);

</script>
</body>
</html>