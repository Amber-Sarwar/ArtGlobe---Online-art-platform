<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>p{
            font-size: 1rem;
        }
        h3{
            color: #230049;
        }
        ul li{
            margin-bottom: 2px;
        }</style>
</head>
<body>
    
</body>
</html>
<?php

session_start();
include("include/connect.php");
include("send_email.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['forgot_email'];
    $query = "SELECT * FROM users_tbl WHERE email='$email'";
    $result = mysqli_query($connect, $query);
    $row=mysqli_fetch_assoc($result);
    if (mysqli_num_rows($result) === 1) {
       $to=$email;
       $Subject="Reset Your Password - ArtGlobe";
       $message="<h3>Hi {$row['name']} ,</h3>
                    <p>We recieve request to reset your password for your accont on <strong>Art GLobe</strong></p>
                    <p> Click here to reset your password<br><a href='https:\\localhost/artGallery/reset_password.php'>reset password</a></p>";
        $_SESSION['reset_email'] = $email;
        smtp_mailer($to, $Subject,$message);
         header("location:".$_SERVER['HTTP_REFERER']);
    }
}
?>
