<?php
session_start();
include("../config/connection.php");
include("../config/function.php");
$user_data = checkUser($con);
// if(isset($_SESSION['Username'])){
//     $username=$_SESSION['Username'];

// }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat</title>

</head>
<body>
    <div class="header">
        <a href="dashboard.php" id="dashboard">Dashboard</a>
        <a href="#" id="users" onclick="users()">Users</a>
        <a href="../logout.php" id="logout">Logout</a>
    </div>
    
    <?php 
    $username=$user_data['Username'];
    $search=mysqli_query($con,"SELECT * FROM users WHERE Username!='$username' ");
    while ($data = mysqli_fetch_assoc($search)){
    ?>
    <div class="body">
        <div class="card">
                <?php
                    if($data['image_url']==="no"){
                        ?>
                        <img src="profile/default.jpg" alt="Profile">                       
                            <form action="../chat_form.php" method="post">
                            <input type="submit" name="submit" value="<?php echo "".$data['Username'] ?>">
                            </form>
                        <?php
                        if($data['Online']==="true"){
                        ?>
                            <h4>🟢 Active now</h4>
                        <?php
                        }else{
                        ?>
                            <h4>⚪ Offline</h4>
                        <?php 
                        }
                    }else{
                        ?>
                        <img src="profile/<?=$data['image_url']?>">
                        <form action="../chat_form.php" method="post">
                            <input type="submit" id="submit" name="submit" value="<?php echo "".$data['Username'] ?>">
                        </form>
                        <?php
                        if($data['Online']==="true"){
                        ?>
                            <h4>🟢 Active now</h4>
                        <?php
                        }else{
                        ?>
                            <h4>⚪ Offline</h4>
                        <?php 
                        }
                        ?>
                    <?php
                    }?>
                
        </div>
    </div>
    <?php
    }
    ?>

    <br><br><br><br><br>
    <br><br><br><br><br>
    <br><br><br><br><br>
<script src="../javaScript/jquery.js"></script>
<script src="../javaScript/sweetalert.js"></script>
<script>
    function body(){
        window.location.replace("message.php");
    }

    function users(){
        window.location.replace("users.php");
    }


    let link = document.createElement('link');
    link.type = 'text/css';
    link.rel = 'stylesheet';
    link.href = '../css/chat.css';
    document.querySelector('head').appendChild(link);
</script>
</body>
</html>