<?php
    session_start();
    $email=$_SESSION['email'];
    include("include/connect.php");
    $title=$_POST['title'];
    $description=$_POST['description'];
    $price=$_POST['price'];
    $art_type= $_POST['art-type'];
    $art_medium=$_POST['art-medium'];
    $dimensions=$_POST['dimensions'];
    $orientation = isset($_POST['orientation']) ? $_POST['orientation'] : 'square';
    $ImageFileName = $_FILES["profile_img"]["name"];
    $TempName = $_FILES["profile_img"]['tmp_name'];
    $Path = "artwork_images/".$ImageFileName; 
    if(isset($_POST["upload"]))
    {
        move_uploaded_file($TempName,$Path);
        if(($art_type != 'sculpture'))
        {$query = "INSERT into artworks_tbl(artist_id,art_type,art_medium,title,description,price,dimensions,orientation,image_url)
                SELECT
                artists_tbl.artist_id,
                art_type_tbl.art_type_id,
                art_medium_tbl.art_medium_id,
                '$title',
                '$description',
                '$price',
                '$dimensions',
                '$orientation',
                '$ImageFileName'
            FROM 
                artists_tbl
            JOIN 
                users_tbl ON users_tbl.user_id = artists_tbl.user_id
            JOIN 
                art_type_tbl ON art_type_tbl.art_type = '$art_type'
            JOIN 
                art_medium_tbl ON art_medium_tbl.art_medium = '$art_medium'
            WHERE
                users_tbl.email='$email'
                           ";
        }
        else{
            $query = "INSERT into artworks_tbl(artist_id,art_type,art_medium,title,description,price,dimensions,image_url)
                SELECT
                artists_tbl.artist_id,
                art_type_tbl.art_type_id,
                art_medium_tbl.art_medium_id,
                '$title',
                '$description',
                '$price',
                '$dimensions',
                '$ImageFileName'
            FROM 
                artists_tbl
            JOIN 
                users_tbl ON users_tbl.user_id = artists_tbl.user_id
            JOIN 
                art_type_tbl ON art_type_tbl.art_type = '$art_type'
            JOIN 
                art_medium_tbl ON art_medium_tbl.art_medium = '$art_medium'
            WHERE
                users_tbl.email='$email'
                           ";
        }
        $result = mysqli_query($connect,$query);
            if(mysqli_affected_rows($connect)>0){
                echo "<script>alert('Inserted Successfully!');
                </script>";
            }
    }
header("location:".$_SERVER['HTTP_REFERER']);
?>