<?php
include("../config/connection.php");
include("../config/function.php");
$user_data = checkUser($con);

// 
if(isset($_POST['upload']) && isset($_FILES['myImage']))
{

    $username = $user_data['Username'];

    $img_name = $_FILES['myImage']['name'];
    $img_size = $_FILES['myImage']['size'];
    $tmp_name = $_FILES['myImage']['tmp_name'];
    $error = $_FILES['myImage']['error'];
    
    if($error === 0){
        if($img_size > 5025000){
            ?>
            <script> 
                    alert("<?php echo "Your file is too large!"?>");
                    window.location.replace('dashboard.php');
                </script>
            <?php 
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
                ?>
                <script> 
                        alert("<?php echo "Uploaded!"?>");
                        window.location.replace('dashboard.php');
                    </script>
                <?php 
            }else{
            ?>
            <script> 
                    alert("<?php echo "You can't upload this type of file!"?>");
                    window.location.replace('dashboard.php');
                </script>
            <?php 
            }


        }

    }else{
    ?>
    <script> 
            alert("<?php echo "Unknown error occured!"?>");
            window.location.replace('userDashboard.php');
        </script>
    <?php 
    }



}
// 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <div class="header">
        <a href="dashboard.php" id="dashboard">Dashboard</a>
        <a href="#" id="users" onclick="users()">Users</a>
        <a href="../logout.php" id="logout">Logout</a>
    </div>
    <div class="content">
        <div class="box">
        <form method="post" action="upload_confirm.php" enctype="multipart/form-data"> 
            <input type="file" id="myImage" name="myImage">
            <input type="submit" name="upload" value="Upload" id="upload">
            </form>
        </div>
    </div>

<script src="../javaScript/jquery.js"></script>
<script src="../javaScript/sweetalert.js"></script>
<script>
    function upload(){
        let upload = $("#upload").val();
        let myImage = $("#myImage").val();

        $.ajax({
            url: 'upload_save.php',
            method: 'post',
            data: {upload: upload, myImage: myImage},
            success: function(e){
                if(e == 1){
                    Swal.fire('Failed!',"Unknown error occured!",'error')
                }else if(e == 2){
                    Swal.fire('Failed!',"Your file is too large!",'error')
                }else if(e == 3){
                    Swal.fire('Failed!',"You can't upload this type of file!",'error')
                }else if(e == 6){
                    Swal.fire('Done!',"Uploaded Successfully",'success')
                    window.location.replace("dashboard.php");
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
    link.href = '../css/upload_confirm.css';
    document.querySelector('head').appendChild(link);
</script>
</body>
</html>