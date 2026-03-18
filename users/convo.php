<?php
session_start();
include("../config/connection.php");
include("../config/function.php");
$user_data = checkUser($con);
$user = $user_data['Username'];
$email = $user_data['Email'];

// if(isset($_POST['submit'])){
//     $username=$_POST['submit'];
// }

if(isset($_SESSION['Username'])){
    $username=$_SESSION['Username'];

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversation</title>
</head>
<body>
    <div class="header">
        <a href="dashboard.php" id="dashboard">Dashboard</a>
        <a href="#" id="users" onclick="delAll()">Delete All</a>
        <input style="display: none;" type="submit" id="deleteAll" value="<?php echo "".$username ?>">
        <a href="../logout.php" id="logout">Logout</a>
    </div>
    
    <div class="info">
        <?php
            echo "<br>";
            $check=mysqli_query($con,"SELECT * FROM users WHERE Username = '$username' ");
            $result=mysqli_fetch_assoc($check);
            if($result['image_url']==="no"){
            ?>
                <img onclick="img()" id="profile" src="profile/default.jpg" alt="Profile">
                <input style="display: none;" type="submit" id="user" value="<?php echo "".$username ?>">
                <h2><?php echo "".$result['Username'] ?></h2>
            <?php
                if($result['Online']==="true"){
                ?>
                    <h5> 🟢 Active Now</h5>
                <?php
                }else{
                ?>
                    <h5> ⚪ Offline</h5>
                <?php
                }
            }else{
            ?>
                <img onclick="img()" id="profile" src="profile/<?=$result['image_url']?>">
                <input style="display: none;" type="submit" id="user" value="<?php echo "".$username ?>">
                <h2><?php echo "".$result['Username'] ?></h2>
            <?php
                if($result['Online']==="true"){
                ?>
                    <h5> 🟢 Active Now</h5>
                <?php
                }else{
                ?>
                    <h5> ⚪ Offline</h5>
                <?php 
                }

            }
        ?>
    </div>
    <?php
        echo "<br><br><br>";
        $find=mysqli_query($con,"SELECT * FROM message WHERE SendTO = '$username' ");
        $findRes=mysqli_fetch_assoc($find);
        // 
        $sendTo=$username;
        // 
        $serchMessage=mysqli_query($con,"SELECT * FROM message WHERE Email = '$email' AND SendTo = '$sendTo' || SendTo = '$user' AND Username = '$sendTo' ");
        $picture=mysqli_query($con,"SELECT * FROM users WHERE Username = '$username' OR Username = '$user' ");
        $res=mysqli_fetch_assoc($picture);

        while($data=mysqli_fetch_assoc($serchMessage)){
            if($data['Email']===$email){
            ?>
                <div class="body_you">
                    <div class="card_you">
                        <div class="imgBox_you">
                            <?php
                                if($res['image_url']==="no"){
                                ?>
                                <!-- <img src="profile/default.jpg" alt="Profile"> -->
                                <h4 id="h4_you">You</h4>
                                <?php
                                    if($res['Online']==="true"){
                                    ?>
                                        <h5>🟢 Active now</h5>
                                    <?php
                                    }else{
                                    ?>
                                        <h5>⚪ Offline</h5>
                                    <?php
                                    }
                                }else{
                                ?>
                                
                                <h4 id="h4_you">You</h4>
                                <?php
                                    if($res['Online']==="true"){
                                    ?>
                                        <h5>🟢 Active now</h5>
                                    <?php
                                    }else{
                                    ?>
                                        <h5>⚪ Offline</h5>
                                    <?php  
                                    }
                                }
                            ?>
                            
                        </div>
                    </div>
                </div>
                <div class="body2_you" onclick="del()">
                    <input style="display: none;" type="submit" id="username" value="<?php echo "".$user ?>">
                    <input style="display: none;" type="submit" id="id" value="<?php echo "".$data['ID'] ?>">
                    <?php 
                        echo "<p>";
                        echo "".$data['MS'];
                        echo "<br><br>".$data['Date'] ." ".$data['Time'];
                        echo "</p>";
                    ?>
                </div>
            <?php
            }else{
            ?>
            <div class="body">
                <div class="card">
                    <div class="imgBox">
                        <?php
                        if($result['image_url']==='no'){
                        ?>
                            <img src="profile/default.jpg">
                            <h4 id="h4"><?php echo "".$username ?></h4>
                        <?php
                            if($result['Online']==="true"){
                            ?>
                                <h5>🟢 Active now</h5>
                            <?php
                            }else{
                            ?>
                                <h5>⚪ Offline</h5>
                            <?php
                            }
                        }else{
                        ?>
                            <img src="profile/<?=$result['image_url']?>">
                            <h4 id="h4"><?php echo "".$username ?></h4>
                        <?php
                            if($result['Online']==="true"){
                            ?>
                                <h5>🟢 Active now</h5>
                            <?php
                            }else{
                            ?>
                                <h5>⚪ Offline</h5>
                            <?php
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
            <div class="body2" id="bodyy">
                <input style="display: none;" type="submit" value="<?php echo "".$username ?>">
                <?php
                    echo "<p>";
                    echo "".$data['MS'];
                    echo "<br><br>".$data['Date'] ." ".$data['Time'];
                    echo "</p>";
                ?>
            </div>
            <?php
            }

        }// END OF WHILE LOOP!
    
    ?>

    
    
    
    


    <div class="textBox">
        <textarea type="text" id="message" placeholder="Type your message..."></textarea>
        <input style="display: none;" type="submit" id="sendTo"  value="<?php echo "".$result['Username'] ?>">
        <input type="submit" id="send" onclick="send()" value="SEND">
    </div>

<br><br><br><br><br>
<br><br><br><br><br>
<br><br><br><br><br>
<script src="../javaScript/jquery.js"></script>
<script src="../javaScript/sweetalert.js"></script>
<script>
    // setInterval(function(){
    //         $("#bodyy").load("exec/convo_load.php").fadeIn("slow");
    //     }, 1000);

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

    // setInterval(function(){
    //     $("body").load("convo.php");
    // }, 1000);

    function delAll(){
        let deleteAll=$("#deleteAll").val();
        $.ajax({
            url: 'reciever/convo_delete_all.php',
            method: 'post',
            data: {deleteAll: deleteAll},
            success: function(e){
                if(e == '1'){
                    Swal.fire(
                    'Done!',
                    "Message Successfully Deleted",
                    'success'
                    )
                    setInterval(function(){
                        window.location.reload("convo.php");
                    }, 1000);
                }else if(e == '2'){
                    Swal.fire(
                    'Error!',
                    "Something Went Wrong",
                    'error'
                    )
                }else if(e == '7'){
                    Swal.fire(
                    'Error!',
                    "All message are already deleted",
                    'error'
                    )
                }
            }
        })
    }

    function img(){
        let user = $("#user").val();
        $.ajax({
            url: '../covo_visitProf.php',
            method: 'post',
            data: {user: user},
            success: function(e){
                if(e == 1){
                    window.location.replace("visit/profile.php");
                }
            }
        })
    }

    // function del(){
    //     let username = $("#username").val();
    //     let id=$("#id").val();
    //     $.ajax({
    //         url: 'reciever/convo_delete.php',
    //         method: 'post',
    //         data: {username: username},
    //         success: function(e){
    //             if(e == '1'){
    //                 Swal.fire(
    //                 'Done!',
    //                 "Message Successfully Deleted",
    //                 'success'
    //                 )
    //                 setInterval(function(){
    //                     window.location.reload("convo.php");
    //                 }, 1000);
    //             }else if(e == '2'){
    //                 Swal.fire(
    //                 'Error!',
    //                 "Something Went Wrong",
    //                 'error'
    //                 )
    //             }
    //         }
    //     })
    // }

    function del_all(){
        alert("delete all");
    }

    function send(){
        let message = $("#message").val();
        let sendTo = $("#sendTo").val();

        $.ajax({
            url: 'ms_save.php',
            method: 'post',
            data: {message: message, sendTo: sendTo},
            success: function(e){
                if(e == '1'){
                    Swal.fire(
                    'Send Failed!',
                    "You didn't type a message",
                    'error'
                    )
                }else if(e == '2'){
                    Swal.fire(
                    'Done!',
                    "Message Successfully Sent!",
                    'success'
                    )
                    setInterval(function(){
                        window.location.reload("convo.php");
                    }, 1000);
                }
            }
        })

    }

    let link = document.createElement('link');
    link.type = 'text/css';
    link.rel = 'stylesheet';
    link.href = '../css/convo.css';
    document.querySelector('head').appendChild(link);

</script>
</body>
</html>