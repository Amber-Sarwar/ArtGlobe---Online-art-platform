<?php
session_start();
if(isset($_GET))
{$email = $_GET['email'];
include("include/connect.php");

// Sanitize input to prevent SQL injection
$email = mysqli_real_escape_string($connect, $email);
// Delete the request from role_requests_tbl
$result=mysqli_query($connect, "select *from users_tbl WHERE email='$email'");
if (mysqli_num_rows($result) === 1) {
    $row = mysqli_fetch_assoc($result);
    $id=$row['user_id'];
    mysqli_query($connect, "DELETE FROM artists_tbl WHERE user_id='$id'");
}
$query="UPDATE users_tbl SET role='buyer' WHERE email='$email'";

mysqli_query($connect, $query);
header("location:view artists.php");}
?>