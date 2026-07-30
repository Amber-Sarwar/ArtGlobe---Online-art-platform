<?php
session_start();
include("include/connect.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_SESSION['email']==$_SESSION['reset_email']){
    $email = $_SESSION['reset_email'];
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    mysqli_query($connect, "UPDATE users_tbl SET password='$new_password' WHERE email='$email'");
    header("location:login.php");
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
<body></body>
<div id="resetModal" class="wrapper" >
    <div class="form-box login">
        <h2>Reset Password</h2>
        <form id="resetForm" action="reset_password.php" method="post" enctype="multipart/form-data">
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
