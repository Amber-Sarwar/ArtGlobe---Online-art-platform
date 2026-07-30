<?php

    $emailErr = $passwordErr = $nameErr = "";
    $name=$email= $password="";
    if(isset($_POST['submit'])){
        if(empty($_POST['name']))
        {
            $nameErr = "USER NAME IS REQUIRED";
        }
        else
        {
            $name = $_POST['name'];
            if(!preg_match("/^[A-Za-z0-9_ ]*$/",$name))
            {
                $nameErr = "Name Can only contain Spaces and alphabets";
            }
        }
        if(empty($_POST['email']))
        {
            $emailErr = "Email is Required";
        }
        else
        {
            $email = $_POST['email'];
            if(! filter_var($email,FILTER_VALIDATE_EMAIL))
            {   
                $regex = "/^[A-Za-z0-9_.-]+@[A-za-z0-9]+.[A-Za-z]+$/";
                $emailErr = "Enter A Valid Email";
            }
        }
        if(empty($_POST['password']))
        {
            $passErr = "Please enter password";
        }
        else{
             include("include/connect.php");
            $query = "SELECT * FROM users_tbl WHERE email='$email'";
            $result = mysqli_query($connect, $query);

            if (mysqli_num_rows($result) > 0){
                $emailErr = "Already account on this email. Please enter other email!"; 
            }
            else{
                $password=password_hash($_POST['password'],PASSWORD_DEFAULT);
           
            $insert_query = "INSERT INTO users_tbl(name,email,password) VALUES('$name','$email','$password')";
            $result = mysqli_query($connect,$insert_query);

            if($result){
                    include "send_email.php";
                    $to=$email;
                    $subject="Welcome to ArtGlobe - Your Account is Ready!";
                    $message="
                    <h3>Hi {$name} ,</h3>
                    <p>Thank you for registering with us! Your account has been successfully created. You can now:</p>
                    <ul>
                        <li>Explore exclusive artwork and collections</li>
                        <li>Join and participate in live auctions </li>
                        <li>Connect with talented artists </li>
                        <li>Manage your bids and favorite artworks </li>
                    </ul>
                    
                    <p> Click here to <a href='localhost/artGallery/login.php'><strong>Login now</strong></a></p>";
                    smtp_mailer($to,$subject,$message);
                    header("location:login.php");
            }
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>register to ArtGlobe</title>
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
            height: 500px;
            background:transparent;
            border: 2px solid #bdbdbd;
            border-radius :20px;
            backdrop-filter: blur(20px);
            box-shadow: 10px 10px 20px #260049;
            display: flex;
            justify-content: center;
            align-items: center;
            margin:4%;
            font-family: Arial, Helvetica, sans-serif;

        }
        .wrapper .form-box{
            text-align: left;
            width: 100%;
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
            width: 85%;
            height: 100%;
            background: transparent;
            border: none;
            outline: none;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 1em;
            color: #260049;
            font-weight: 600;
            padding: 0 35px 5px;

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
        .remember-forget{
            font-size: .9em;
            color: #260049;
            font-weight: 500;
            margin: -15px 0 15px;
            display: flex;
            justify-content: space-between;
        }
        .remember-forget label input{
            accent-color: #260049;
            margin-right: 6px;
        }
        .remember-forget a{
            color: #260049;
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
        p{
            font-size: 1rem;
        }
        h3{
            color: #230049;
        }
        ul li{
            margin-bottom: 2px;
        }
    </style>
</head>
<body>
    <div class="wrapper" >
        <div class="form-box register" >
            <h2>Registeration</h2>
            <form action="register.php" method="post" enctype="multipart/form-data">
                <div class="input-box">
                    <span class="icon"><i class="fas fa-user"></i>
                    </span>
                    <input type="text" name="name" required>
                    <label for="name">Username</label> 
                </div>
                <div class="input-box">
                    <span class="icon"><i class="fas fa-envelope"></i>
                    </span>
                    <input type="email" name="email" required>
                    <label for="email">Email</label> 
                </div>
                <div class="input-box">
                    <span class="icon"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" required>
                    <label for="password">Password</label> 
                </div>
                <div class="remember-forget">
                    <label for=""><input type="checkbox">I agree to the term & conditions</label>
                </div>
                <div class="login-register">
                    <p style="color:red;"><?php if($emailErr)
                    echo $emailErr;
                    ?></p>
                </div>
                <button class="btn" type="submit" name="submit">Register</button>
                <div class="login-register">
                    <p>Already have an account?<a href="login.php" class="login-link">Login</a></p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
