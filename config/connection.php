<?php
    $dbhost = "localhost";
    $user = "root";
    $password = "";
    $name = "chatbox";
    // $dbhost = "localhost";
    // $user = "id19753594_chatboxapp";
    // $password = "yx(lz3*WhI719>za";
    // $name = "id19753594_chatbox";

    if(!$con=mysqli_connect($dbhost, $user, $password, $name)){
        die("Failed to connect!");
    }
    
    mysqli_set_charset($con, 'utf8mb4');