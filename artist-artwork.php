<?php 
       session_start();
        if(isset($_SESSION['email']))
        {
            include"include/user-header.php";
        }
        else{
             include"include/header.php";
        }
include("include/connect.php");
echo "<div class='margin'>

        </div>";
        $id=$_POST['artist_id'];
        $artist_result=mysqli_query($connect,"SELECT artists_tbl.* FROM artists_tbl JOIN users_tbl ON artists_tbl.user_id=users_tbl.user_id WHERE users_tbl.user_id='$id'"); 
        if(mysqli_num_rows($artist_result)===1){
            $artist=mysqli_fetch_assoc($artist_result);
        }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>artwork</title>
    <style>
        *{
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }
        img{
            width: minmax(30vw,35vw);
            height: auto;
            vertical-align: middle;
            display: inline-block;
        }
        .grid-wrapper > div {
            display: flex;
            justify-content: flex-start;
            align-items: center;
            position: relative;
    overflow: hidden;
    border-radius: 6px;

        }
        .grid-wrapper > div > img{
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 5px;
            box-shadow: 3px 3px 6px rgb(119, 119, 119);
        }
        .grid-wrapper{
            display: grid;
            grid-gap: 10px;
            grid-template-columns: repeat(auto-fit,minmax(200px,1fr));
            grid-auto-rows: 250px;
            grid-auto-flow: dense;
            margin: 50px 20px;
        }
        .grid-wrapper > div:hover img {
    filter: blur(2px);
    transform: scale(1.02);
    transition: 0.3s ease;
}

/* Overlay text container */
.overlay-container {
    position: absolute;
    bottom: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    color: #fff;
    padding: 10px;
    font-size: 14px;
    opacity: 0;
    transform: translateY(100%);
    /* transition: 0.3s ease; */
}
.overlay-info{
    color: white;
    font-weight: bold;
    font-size: 1.5rem;
    position: absolute;
    bottom: 10px;
    left: 5px;
}
.overlay-info span{
    color:rgb(211, 211, 211);
}
.grid-wrapper > div:hover .overlay-container {
    opacity: 1;
    transform: translateY(0);
}

/* Top-left icons */
.overlay-icons {
    position: absolute;
    top: 10px;
    right: 10px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    opacity: 0;
    transition: 0.3s ease;
}

.grid-wrapper > div:hover .overlay-icons {
    opacity: 1;
}

.overlay-icons button {
    display: flex;
    align-items: center;
    justify-content: center;
    color: #230049;
    border: none;
    padding: 10px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 1.5rem;
    box-shadow: 0 1px 4px rgba(0,0,0,0.3);
    background: white;
    text-align: center;

}

.overlay-icons button:hover {
    scale:1.04;
}
        .grid-wrapper > div:hover img {
    /* filter: blur(2px); */
    transform: scale(1.02);
    transition: 0.3s ease;
}
.grid-wrapper .wide{
    grid-column: span 2;
}
.grid-wrapper .tall{
    grid-row: span 2;
}
.grid-wrapper .big{
    grid-column: span 2;
    grid-row: span 2;
}
    </style>
</head>
<body>
    <div class="artistProfile">
        <div class="image">
            <img src="profile_images/" alt="">
        </div>
    </div>
    <?php

$query = "SELECT * FROM artworks_tbl WHERE artist_id='$id';";
$result = mysqli_query($connect, $query);
if(mysqli_num_rows($result)>0){
    echo "<div class='grid-wrapper'>";
    while($row = mysqli_fetch_assoc($result)){
    $favorit_result=mysqli_query($connect,"SELECT favorites.* FROM favorites  JOIN users_tbl ON favorites.
user_id=users_tbl.user_id WHERE users_tbl.email='$email' AND favorites.artwork_id={$row['artwork_id']}");


        $title = htmlspecialchars($row['title']);
$price = number_format($row['price']);
$status = ucfirst($row['status']); // e.g., Available, Sold
$image = $row['image_url'];
$orientationClass = '';

if ($row['orientation'] === 'Portrait') $orientationClass = 'tall';
else if ($row['orientation'] === 'Landscape') $orientationClass = 'wide';
else if ($row['orientation'] === 'square') $orientationClass = 'big';

echo "
<div class='$orientationClass'>
    <img src='artwork_images/$image' alt='artwork image'>
    
<div class='overlay-container'>
    <div class='overlay-icons'>
        <button title='Add to Cart' ><i class='fas fa-shopping-cart' ></i></button>";
        if(mysqli_num_rows($favorit_result)==1)
        
        {
            echo"
        <form action='favorite.php' method='POST' enctype='multipart/form-data' >
        <input type='hidden' name='artwork_id' value='{$row['artwork_id']}'>
        <button><i class='fas fa-heart' ></i></button>
        </form>'";}
        else{
            echo"<form action='favorite.php' method='POST' enctype='multipart/form-data' >
        <input type='hidden' name='artwork_id' value='{$row['artwork_id']}'>
        <button><i class='far fa-heart' ></i></button>
        </form>";
        }
    echo"</div>
    
    <div class='overlay-info'>
        <strong style='padding:20px'>$title</strong><br>
        <span>Status: $status</span><br>
        <span>Price: Rs $price</span>
    </div>
</div>
</div>";
}
    echo "</div>";
}
include "include/footer.php";

?>
</body>
</html>

