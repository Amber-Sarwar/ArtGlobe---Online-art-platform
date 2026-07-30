<?php

  if(isset($_POST['submit_comment']))
    {
    session_start();
    $email=$_SESSION['email'];
    $artwork_id=$_POST['artwork_id'];
    $comment=$_POST['comment'];
    include("include/connect.php");
    $query="INSERT INTO comments_tbl(user_id,artwork_id,comment_text)
    SELECT users_tbl.user_id,
    '$artwork_id',
    '$comment'
     FROM users_tbl WHERE users_tbl.email='$email'";
    mysqli_query($connect,$query);
        
  }
  header("location:artwork-detail.php?id=$artwork_id");
?>