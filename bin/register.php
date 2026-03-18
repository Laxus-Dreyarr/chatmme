<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create account</title>
</head>
<body>
    <div class="box">
        <div class="form">
            <h2>Sign Up</h2>
            <div class="inputBox">
                <input type="text" id="email" required>
                <span>Email</span>
                <i></i>
            </div>
            <div class="inputBox">
                <input type="text" id="username" required>
                <span>Username</span>
                <i></i>
            </div>
            <div class="inputBox">
                <input type="password" id="pwd" required>
                <span>Password</span>
                <i></i>
            </div>
            <div class="inputBox">
                <input type="password" id="pwdRepeat" required>
                <span>Repeat Password</span>
                <i></i>
            </div>
            <div class="links">
                <a href="#"></a>
                <a href="../index.php">← BACK</a>
            </div>
            <input type="submit" id="login" onclick="register()" value="Register">
        </div>
    </div>
<script src="../javaScript/jquery.js"></script>
<script src="../javaScript/sweetalert.js"></script>
<script>
    function register(){
        let email = $("#email").val();
        let username = $("#username").val();
        let pwd = $("#pwd").val();
        let pwdRepeat = $("#pwdRepeat").val();

        $.ajax({
            url: 'registerSave.php',
            method: 'post',
            data: {email: email, username: username, pwd: pwd, pwdRepeat: pwdRepeat},
            success: function(e){
                if(e == 1){
                    Swal.fire(
                    'Failed!',
                    "Please fill up the form!",
                    'error'
                    )
                }else if(e == 2){
                    Swal.fire(
                    'Failed!',
                    "Invalid email address!",
                    'error'
                    )
                }else if(e == 3){
                    Swal.fire(
                    'Failed!',
                    "Password doesn't match to Repeat Password!",
                    'error'
                    )
                }else if(e == 4){
                    Swal.fire(
                    'Failed!',
                    "Email/Username already exist!",
                    'error'
                    )
                }else if(e == 6){
                    Swal.fire(
                    'Failed!',
                    "Something Went Wrong!",
                    'error'
                    )
                }else if(e == 5){
                    Swal.fire(
                    'Good Job',
                    "Registration Complete!",
                    'success'
                    )
                    alert("The Confirmation code was send to your email address, Please check to confirm if it's really you!");
                    window.location.replace('verification.php');
                }
            }
        })
    }


    let link = document.createElement('link');
    link.type = 'text/css';
    link.rel = 'stylesheet';
    link.href = '../css/register.css';
    document.querySelector('head').appendChild(link);
</script>
</body>
</html>