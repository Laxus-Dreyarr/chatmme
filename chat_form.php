<?php
session_start();
include("config/connection.php");
include("config/function.php");


if(isset($_POST['submit'])){
    $submit=$_POST['submit'];
    $q=mysqli_query($con,"SELECT * FROM users WHERE Username='$submit' ");
    $r=mysqli_fetch_assoc($q);
    $_SESSION['Username']=$r['Username'];
    ?>
    <script>
        window.location.replace("users/convo.php");
    </script>
    <?php

}

