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
    <title>Users</title>

</head>
<body>
    <div class="header">
        <a href="dashboard.php" id="dashboard">Dashboard</a>
        <a href="users.php" id="users">Users</a>
        <a href="../logout.php" id="logout">Logout</a>
    </div>
    <div  class="container"> 
	<div class="content"> 

	</div>
	<div class="box"> 
		<h2>Users</h2>
        <?php
        $search = "SELECT * FROM users ";
        $result = mysqli_query($con, $search);
        while ($image = mysqli_fetch_assoc($result)){
            if($user_data['Username']===$image['Username']){
                if($image['image_url']==="no"){
                    ?>
                        <img src="profile/default.jpg" alt="Profile">
                    <?php
                        if($image['Online']==="true"){
                            echo "<p>🟢You" ."</p><br>";
                            echo "<p>Account Created: ".$image['Date'] ." ".$image['Time'] ."</p><br><br>";
                        }else{
                            echo "<p>⚪You" ."</p><br>";
                            echo "<p>Account Created: ".$image['Date'] ." ".$image['Time'] ."</p><br><br>";
                        }
            
                    }else{
                    ?>
                        <img src="profile/<?=$image['image_url']?>">
                    <?php
                        if($image['Online']==="true"){
                            echo "<p>🟢You" ."</p><br>";
                            echo "<p>Account Created: ".$image['Date'] ." ".$image['Time'] ."</p><br><br>";
                        }else{
                            echo "<p>⚪You" ."</p><br>";
                            echo "<p>Account Created: ".$image['Date'] ." ".$image['Time'] ."</p><br><br>";
                        }
                    }
                    ?>
            <?php
            }else{
                if($image['image_url']==="no"){
            ?>
                <img src="profile/default.jpg" alt="Profile">
            <?php
                    if($image['Online']==="true"){
                        echo "<p>🟢".$image['Username'] ."</p><br>";
                        echo "<p>Account Created: ".$image['Date'] ." ".$image['Time'] ."</p><br><br>";
                    }else{
                        echo "<p>⚪".$image['Username'] ."</p><br>";
                        echo "<p>Account Created: ".$image['Date'] ." ".$image['Time'] ."</p><br><br>";
                    }
                
                }else{
                ?>
                <img src="profile/<?=$image['image_url']?>">
                <?php
                    if($image['Online']==="true"){
                        echo "<p>🟢".$image['Username'] ."</p><br>";
                        echo "<p>Account Created: ".$image['Date'] ." ".$image['Time'] ."</p><br><br>";
                    }else{
                        echo "<p>⚪".$image['Username'] ."</p><br>";
                        echo "<p>Account Created: ".$image['Date'] ." ".$image['Time'] ."</p><br><br>";
                    }
                }
            }
        }
        ?>
	</div>
	<div class="box2"> 

	</div>
</div>

<br><br><br><br>
<br><br><br><br>
<br><br><br><br>
<br><br><br><br>
<script src="../javaScript/jquery.js"></script>
<script src="../javaScript/sweetalert.js"></script>
<script>
    let link = document.createElement('link');
    link.type = 'text/css';
    link.rel = 'stylesheet';
    link.href = '../css/users.css';
    document.querySelector('head').appendChild(link);
</script>

</body>
</html>