<?php
    session_start();
    $email=$_SESSION['email'];
    include("include/connect.php");
    $check = mysqli_query($connect, "SELECT * FROM role_requests_tbl WHERE user_email='$email'");
    if (mysqli_num_rows($check) == 0) {
        mysqli_query($connect, "INSERT INTO role_requests_tbl (user_email) VALUES ('$email')");
        
    }
    header("location:index.php");
?>