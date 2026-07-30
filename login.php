<?php
// session_set_cookie_params(86400 * 30); // 30 days
session_start();
include("include/connect.php");

$emailErr = $passErr = "";
$email = $password = "";
if (isset($_POST['submit'])) {
        if (empty($_POST['email'])) {
            $emailErr = "Email is Required";
        } else {
            $email = $_POST['email'];
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $emailErr = "Enter A Valid Email";
            }
        }

        if (empty($_POST['password'])) {
            $passErr = "Please enter password";
        } else {
            $password = $_POST['password'];
        }

        if (empty($emailErr) && empty($passErr)) {
            $query = "SELECT * FROM users_tbl WHERE email='$email'";
            $result = mysqli_query($connect, $query);

            if (mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                $hashedPassword = $row['password'];

                if (password_verify($password, $hashedPassword)) {
                    $_SESSION['email'] = $email;
                    $query = "SELECT * FROM users_tbl WHERE email='$email'";
                    $result = mysqli_query($connect, $query);

                    if (mysqli_num_rows($result) === 1) {
                        if($_POST["remember"]){
                    $remember=$_POST["remember"];
                    //     // Always generate and set login token for persistent login
                    // $token = bin2hex(random_bytes(32));
                    // mysqli_query($connect, "UPDATE users_tbl SET login_token='$token' WHERE email='$email'");
                    // setcookie("login_token", $token, time() + (86400 * 30), "/", "", false, true); // 30 days, root path
                        setcookie("remember_email", $email, time() + (36000*24*365));
                        setcookie("remember", $remember, time() + (36000*24*365));
                    }
                    else{
                        setcookie("remember_email", "", time() + (36000*24*365));
                        setcookie("remember", "", time() + (36000*24*365));
                    }
                        $row = mysqli_fetch_assoc($result);
                        $remember=$email="";
                        if($row['role']==='buyer'||$row['role']==='artist'){
                            $_SESSION['role'] = $row['role'];
                            header("Location: index.php");
                        }
                    
                        else if($row['role']==='admin'){
                            $_SESSION['role'] = 'admin';
                            header("Location: admin-dashboard.php");
                            exit();
                        }
                        
                    } 
            } else {
                $passErr = "Incorrect password";
            }
        }else{
            $emailErr = "No account found with that email";
        }
}
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>login to ArtGlobe</title>
    <link rel="stylesheet" href="font awesome/css/all.min.css">

    <style>
        body{
            background-image: url("artwork_images/josh-liu-Tjio9DgtIls-unsplash.jpg");
            background-repeat: no-repeat;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            align-content: center;
        }
        .wrapper{
            width: 400px;
            height: 440px;
            background:transparent;
            border: 2px solid #bdbdbd;
            border-radius :20px;
            backdrop-filter: blur(20px);
            box-shadow: 10px 10px 20px #260049;
            display: flex;
            justify-content: center;
            align-items: center;
            margin:7%;
            font-family: Arial, Helvetica, sans-serif;

        }
        .wrapper .form-box{
            text-align: left;
            width: 100%;
            padding: 40px;
        }
        .wrapper .forgot{
            text-align: left;
            width: 80%;
            padding: 40px;
        }
        .form-box h2{
            font-size: 2em;
            color: #260049;
            text-align: center;
        }
        .input-box{
            position: relative;
            width: 100%;
            height: 50px;
            border-bottom: 2px solid #260049;
            margin: 30px 0;
        }
       
        .input-box label{
            position: absolute;
            top: 50%;
            left: 20px;
            transform: translateY(-50%);
            font-size: 1em;
            color: #260049;
            font-weight: 500;
            pointer-events: none;
            text-align: left;

        }
        .input-box input{
            width: 80%;
            height: 100%;
            background: transparent;
            border: none;
            outline: none;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 1em;
            color: #260049;
            font-weight: 600;
            padding: 0 35px 2px;
            transition: .3s;

        }
        .input-box input:focus~label,
        .input-box input:valid~label{
            top: -5px;
        }
        .input-box .icon i{
            position: absolute;
            right: 8px;
            font-size: 1.2em;
            color: #260049;
            line-height: 57px;

        }
        .remember-forget,.request{
            font-size: .9em;
            color: #260049;
            font-weight: 500;
            margin: -15px 0 15px;
            display: flex;
            justify-content: space-between;
        }
        .remember-forget label input,.request label input{
            accent-color: #260049;
            margin-right: 6px;
        }
        .remember-forget a,.request label{
            color: #260049;  
            font-weight: 500;
            text-decoration: none;
        }
        .remember-forget a:hover{
            text-decoration: underline;
        }
        .btn{
            width: 100%;
            height: 45px;
            background-color: #260049;
            border: none;
            outline: none;
            border-radius: 6px;
            font-size: 1em;
            color: #fff;
            font-weight: 500;
            cursor: pointer;
        }
      
        .login-register{
            font-size: .9em;
            color: #260049;
            text-align: center;
            font-weight: 500;
            margin: 25px 0 10px;
        }
        .login-register p a{
            color: #260049;
            text-decoration: none;
            font-weight: 600;
            margin: 0 5px;
        }
        .login-register p a:hover{
            text-decoration: underline;
        }

    </style>
</head>
<script>
function showModal(id) {
    document.getElementById("forgotModal").style.display = "block";
    document.getElementById("login-form").style.display = "none";
    document.getElementById("otpModal").style.display = "none";
    document.getElementById("resetModal").style.display = "none";
    document.getElementById(id).style.display = "block";
}

document.getElementById("forgotForm").addEventListener("submit", function(e) {
    e.preventDefault();
    const email = this.forgot_email.value;
    fetch("send_otp.php", {
        method: "POST",
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `email=${email}`
    })
    .then(res => res.text())
    .then(data => {
        if (data === "success") {
            showModal('otpModal');
        } else {
            document.getElementById("forgotMsg").textContent = data;
        }
    });
});

document.getElementById("otpForm").addEventListener("submit", function(e) {
    e.preventDefault();
    const otp = this.otp.value;
    fetch("verify_otp.php", {
        method: "POST",
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `otp=${otp}`
    })
    .then(res => res.text())
    .then(data => {
        if (data === "success") {
            showModal('resetModal');
        } else {
            document.getElementById("otpMsg").textContent = data;
        }
    });
});

document.getElementById("resetForm").addEventListener("submit", function(e) {
    e.preventDefault();
    const pass = this.new_password.value;
    fetch("reset_password.php", {
        method: "POST",
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `new_password=${pass}`
    })
    .then(res => res.text())
    .then(data => {
        document.getElementById("resetMsg").textContent = data;
        setTimeout(() => {
            window.location.href = "login.php";
        }, 3000);
    });
});
</script>

<body>
    <div class="wrapper" id="login-form">
        <div class="form-box login" >
            <h2>Login</h2>
            <form action="login.php" method="POST" enctype="multipart/form-data" >
                <div class="input-box">
                    <span class="icon"><i class="fas fa-envelope"></i>
                    </span>
                    <input type="email" name="email" value="<?php  if(!empty($email)){
                        echo $email;}elseif(isset($_COOKIE['remember_email'])){
                        echo $_COOKIE['remember_email'];}?>">
                    <label for="email">Email</label> 
                </div>
                <div class="input-box">
                    <span class="icon"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" required>
                    <label for="password">Password</label> 
                </div>
                <div class="remember-forget">
                    <label for=""><input type="checkbox" name="remember"  <?php  if(!empty($remember)){
                        echo 'checked';}elseif(isset($_COOKIE['remember'])){
                        echo 'checked';}?> value="True">Remember Me</label>
                    <a href="#" onclick="showModal('forgotModal')">Forgot Password?</a>
                </div>
                <div class="login-register">
                    <p style="color:red;"><?php  $message = $emailErr?$emailErr:$passErr;
                            echo $message;
                    ?></p>
                </div>
                <button class="btn" type="submit" name="submit">Log in</button>
                <div class="login-register">
                    <p>Don't have an account?<a href="register.php" class="register-link">Register</a></p>
                </div>
            </form>
        </div>
    </div>
<!-- Forgot Password Modal -->
<div id="forgotModal" class="wrapper" style="display:none;">
    <div class="form-box forgot">
        <h2 style="margin-bottom:10vh">Forgot Password</h2>
        <form id="forgotForm" action="send_link.php" method="post" enctype="multipart/form-data">
            <div class="input-box">
                <span class="icon"><i class="fas fa-envelope"></i></span>
                <input type="email" name="forgot_email" required>
                <label for="forgot_email">Enter Your Email</label>
            </div>
            <button type="submit" class="btn">Send Reset Link</button>
        </form>
        <p id="forgotMsg" style="color:green;"></p>
    </div>
</div>

<!-- OTP Verification Modal -->
<div id="otpModal" class="wrapper" style="display:none;">
    <div class="form-box login">
        <h2>Enter OTP</h2>
        <form id="otpForm">
            <div class="input-box">
                <span class="icon"><i class="fas fa-key"></i></span>
                <input type="text" name="otp" maxlength="6" required>
                <label for="otp">Enter 6-digit OTP</label>
            </div>
            <button type="submit" class="btn">Verify OTP</button>
        </form>
        <p id="otpMsg" style="color:red;"></p>
    </div>
</div>

<!-- Reset Password Modal -->
<div id="resetModal" class="wrapper" style="display:none;">
    <div class="form-box login">
        <h2>Reset Password</h2>
        <form id="resetForm">
            <div class="input-box">
                <span class="icon"><i class="fas fa-lock"></i></span>
                <input type="password" name="new_password" required>
                <label for="new_password">New Password</label>
            </div>
            <button type="submit" class="btn">Reset Password</button>
        </form>
        <p id="resetMsg" style="color:green;"></p>
    </div>
</div>

</body>
</html>