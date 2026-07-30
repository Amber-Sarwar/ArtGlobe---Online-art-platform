<?php
session_start();
include("include/connect.php");
if(isset($_GET))
{
$email = $_GET['email'];
$email = mysqli_real_escape_string($connect, $email);
include "send_email.php";
// Update user role to artist
$query = "UPDATE users_tbl SET role='artist' WHERE email='$email'";
$del_query = "DELETE FROM role_requests_tbl WHERE user_email='$email'";
$result=mysqli_query($connect, $query);

    if (mysqli_query($connect, $query) && mysqli_query($connect, $del_query)) {
    // Compose email
    $subject = "Artist Request Accepted";
    $message = "Congratulations ! Your request to become an artist on ArtGlobe has been accepted. You can now upload your artworks and host an auctions.";
smtp_mailer($email,$subject,$message);
   

} else {
    echo "<script>alert('Failed to process request.')</script>";
}}
header("location:".$_SERVER['HTTP_REFERER']);
?>