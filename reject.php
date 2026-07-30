<?php
session_start();
$email = $_GET['email'];
include("include/connect.php");

// Sanitize input to prevent SQL injection
$email = mysqli_real_escape_string($connect, $email);
// Delete the request from role_requests_tbl
$del_query = "DELETE FROM role_requests_tbl WHERE user_email='$email'";

mysqli_query($connect, $del_query);
header("location:manage-request.php")
?>
