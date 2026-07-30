<?php
    $comment_id=$_GET['id'];
    include("include/connect.php");
    $query="SELECT artwork_id FROM comments_tbl WHERE comment_id='$comment_id'";
    $result = mysqli_query($connect,$query);
    $row = mysqli_fetch_assoc($result);
    $artwork_id = $row['artwork_id'];

    $query="DELETE FROM comments_tbl WHERE comment_id='$comment_id'";
    mysqli_query($connect,$query);
    header("location:artwork-details.php?id=$artwork_id");
?>