<?php
    session_start();
    $email=$_SESSION['email'];
    $artist_name=$_POST['artist_name'];
    $shipping_address=$_POST['shipping_address'];
    if($_SESSION['role']==='artist'){
        $bio=$_POST['bio'];
    }
    
    $ImageFileName = $_FILES["profile_img"]["name"];
    $TempName = $_FILES['profile_img']['tmp_name'];
    $Path = 'profile_images/'.$ImageFileName; 
    move_uploaded_file($TempName,$Path);
    include("include/connect.php");
    if($_SESSION['role']==='artist'){
    $result=mysqli_query($connect, "UPDATE users_tbl u JOIN artists_tbl a ON u.user_id=a.user_id SET u.name='$artist_name',u.shipping_address='$shipping_address',a.bio='$bio',u.profile_image='$ImageFileName' WHERE u.email='$email'");
    }
    else if($_SESSION['role']==='buyer'){
    $result=mysqli_query($connect, "UPDATE users_tbl SET name='$artist_name',shipping_address='$shipping_address', profile_image='$ImageFileName' WHERE email='$email'");
    }
    if(mysqli_affected_rows($connect)>0){
        header("location:".$_SERVER['HTTP_REFERER']);
    }

?>
