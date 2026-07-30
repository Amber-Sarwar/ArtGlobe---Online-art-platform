<?php
    $connect = mysqli_connect(hostname:"localhost",username:"root",password:"",database:"art_gallery");
    if(!$connect)
    {
        die(mysqli_connect_error());
    }

    
?>