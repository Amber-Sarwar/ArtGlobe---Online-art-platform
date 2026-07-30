<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

    if(isset($_POST['add-favorit']))
    {
        $email=$_SESSION['email'];
    $artwork_id=$_POST['artwork_id'];
    include "include/connect.php";
    $favorit_result=mysqli_query($connect,"SELECT favorites.* FROM favorites  JOIN users_tbl ON favorites.
    user_id=users_tbl.user_id WHERE users_tbl.email='$email' AND favorites.artwork_id='$artwork_id'");
    if(mysqli_num_rows($favorit_result)==1){
        mysqli_query($connect,"DELETE FROM favorites WHERE artwork_id='$artwork_id';");
        
    }
    else{
         mysqli_query($connect,"INSERT INTO favorites (user_id,artwork_id)
    SELECT
    users_tbl.user_id ,
    '$artwork_id'
    FROM users_tbl WHERE users_tbl.email='$email'
    ;");
    }

    
}
header("Location:".$_SERVER['HTTP_REFERER']);
?>