

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ArtGlobe: Manage Requests</title>
    <link rel="stylesheet" href="style.css">
    <style>
  :root {
    --primary-color: #230049;
    --light-border: #ccc;
    --font-family: 'Arial', sans-serif;
  }

  body {
    margin: 0;
    font-family: var(--font-family);
    background-color: #fdfdfd;
  }

  .art-body {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 20px;
    padding: 5px 1vw;
    box-sizing: border-box;
    margin-bottom: 30px;
  }

  .image-card {
    width: 300px;
    min-width: 250px;
    background: white;
    border: 1px solid var(--primary-color);
    border-radius: 10px;
    box-shadow: 0 4px 5px #230049;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    position: relative;
    transition: transform 0.2s ease;
  }

  .image-card:hover {
    transform: scale(1.02);
  }

  .image-card img{
    width: 100%;
    height: 250px;
    min-height: 200px;
    object-fit: cover;
  }

  .artists-details {
    padding: 1rem;
    display: flex;
    flex-direction: column;
    gap: 10px;
  }
  .art-content h3 {
    margin: 0;
    font-size: 1.2rem;
    font-weight: bold;
    color: var(--primary-color);
  }

  .art-content p {
    margin: 5px 0;
    font-size: 0.95rem;
    color: #333;
  }

  .artworkbtn {
    margin-top: 2px;
    margin-bottom: 12px;
    opacity: 0;
    transform: translateY(10px);
    transition: opacity 0.3s ease, transform 0.3s ease;
  }

  .image-card:hover .artworkbtn {
    opacity: 1;
    transform: translateY(0);
  }

  .artworkbtn a {
    margin: 0px auto;
    text-decoration: none;
    text-align: center;
    display: block;
    width: 80%;
    background-color: var(--primary-color);
    color: white;
    font-weight: bold;
    font-size: 0.95rem;
    padding: 10px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.3s ease;
  }

  .artworkbtn a:hover {
    background-color: #150030;
  }

  .message {
    font-size: 1.4rem;
    text-align: center;
    height: 70vh;
    display: flex;
    align-items: center;
    justify-content: center;
    color: rgb(126, 126, 126);
    font-weight: bold;
  }

  @media screen and (max-width: 768px) {
    .image-card img {
      height: 30vh;
    }
    .art-content h3 {
      font-size: 1rem;
    }
    .art-content p {
      font-size: 0.85rem;
    }
  }

</style>

</head>
<?php 
session_start();
        if(isset($_SESSION['email']))
        {
            include"include/user-header.php";
        }
        else{
             include"include/header.php";
        }
   ?>
<body>
  <div class="margin" style="height:19vh;">

      </div>
      <?php
          include("include/connect.php");
          $query = "SELECT 
              artists_tbl.*, 
              users_tbl.name AS artist_name, 
              users_tbl.email, 
              users_tbl.profile_image AS artist_image 
          FROM 
              artists_tbl
          JOIN 
              users_tbl ON artists_tbl.user_id = users_tbl.user_id;";
          $result = mysqli_query($connect, $query);
          if (mysqli_num_rows($result) > 0) {
              echo "<div class='art-body'>";
              while ($row = mysqli_fetch_assoc($result)) {
                  echo "
                  <div class='image-card'>
                      <img src='profile_images/{$row['artist_image']}' alt='artist'>
                      <div class='artists-details'>
                          <h4>{$row['artist_name']}</h4>
                          <p>
                              <div style='margin-bottom:2px;'><strong >Email:</strong> {$row['email']}</div>
                              <div><strong>Bio:</strong> {$row['tagline']}</div>
                          </p>
                      </div>
                      <div class='artworkbtn'>
                      <a href='artist_profile.php?artist_id={$row['artist_id']}'>View Profile</a >
                      </div>
                  </div>";
              }
               echo "</div>";
              } 
              else{
                  echo "<script> alert('No Artwork Found');</script>";
              }
              
              include "include/footer.php";
             
              
      ?>
</body>
<?php

?>
</html>
