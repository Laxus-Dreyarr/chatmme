<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Your Account</title>
</head>
<body>
    <div class="box">
        <div class="form">
            <h2>Sign In</h2>
            <div class="inputBox">
                <input type="text" id="username" required>
                <span>Username/Email</span>
                <i></i>
            </div>
            <div class="inputBox">
                <input type="password" id="pwd" required>
                <span>Password</span>
                <i></i>
            </div>
            <div class="links">
                <a href="#">Forgot Password?</a>
                <a href="../index.php">← back</a>
            </div>
            <input type="submit" id="login" onclick="login()" value="Login">
        </div>
    </div>

<script src="../javaScript/jquery.js"></script>
<script src="../javaScript/sweetalert.js"></script>
<script>
    function login(){
        let username = $("#username").val();
        let pwd = $("#pwd").val();

        $.ajax({
            url: '../loginSave.php',
            method: 'post',
            data: {username: username, pwd: pwd},
            success: function(e){
                if(e == 1){
                    Swal.fire(
                    'Failed!',
                    "Please fill up the form!",
                    'error'
                    )
                }else if(e == 2){
                    Swal.fire(
                    "You don't have an account!",
                    "Please create an account",
                    'error'
                    )
                }else if(e == 3){
                    Swal.fire(
                    'Failed!',
                    "Wrong Password!",
                    'error'
                    )
                }else if(e == 7){
                    Swal.fire(
                    'Good Job',
                    "Login Successfully!",
                    'success'
                    )
                    alert("Welcome");
                    window.location.replace("../users/dashboard.php");
                }
            }
        })
    }


    let link = document.createElement('link');
    link.type = 'text/css';
    link.rel = 'stylesheet';
    link.href = '../css/login.css';
    document.querySelector('head').appendChild(link);
</script>
</body>
</html>