<?php

session_start();
$email='';
include("include/connect.php");
if(isset($_SESSION['email']))
{
    $email=$_SESSION['email'];
}
// Safely assign with fallback values
if(isset($_POST['submit_feedback'])){
    
    $feedback = $_POST['feedback'];
    $insert = mysqli_query($connect, "
        INSERT INTO feedback_tbl (user_email, feedback)
        VALUES ('$email', '$feedback')
    ");
}
header("location:".$_SERVER['HTTP_REFERER']);
?>