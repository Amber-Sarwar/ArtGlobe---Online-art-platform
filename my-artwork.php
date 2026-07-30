<?php
session_start();
include("include/connect.php");
if(isset($_POST['host_auction'])){
  $email = $_SESSION['email'];
  $artwork_id = $_POST['artwork_id'];
  $starting_price = $_POST['starting_price'];
  $min_increment = $_POST['min_increment'];
  $start_time = $_POST['start_datetime'];
  $end_time = $_POST['end_datetime'];
  if($end_time < $start_time){
    echo "<script>alert('End Time is Less than Start Time!');</script>";
  }
  else{
  $query = "INSERT INTO auction_request_tbl (email,artwork_id, start_time, end_time, starting_bid, minimum_increment) 
            VALUES ('$email','$artwork_id', '$start_time', '$end_time', '$starting_price', '$min_increment');";
  mysqli_query($connect, $query);
  if(mysqli_affected_rows($connect)>0){
      echo "<script>alert('Request is submitted successfully!');</script>";
  }
  else{
      echo "<script>alert('Some error try again later!');</script>";
  }
  }
}
?>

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

  .artwork-body {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 20px;
    padding: 30px 5vw;
    box-sizing: border-box;
  }

  .image-card {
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

  .image-card img.art-image {
    width: 100%;
    height: 40vh;
    object-fit: cover;
  }

  .artwork-details {
    padding: 15px;
    color: var(--primary-color);
    display: flex;
    flex-direction: column;
    gap: 10px;
  }

  .artist-name {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .artist-name img {
    height: 30px;
    width: 30px;
    border-radius: 50%;
    object-fit: cover;
    border: 1px solid var(--light-border);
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

  .auctionbtn {
    margin-top: auto;
    opacity: 0;
    transform: translateY(10px);
    transition: opacity 0.3s ease, transform 0.3s ease;
  }

  .image-card:hover .auctionbtn {
    opacity: 1;
    transform: translateY(0);
  }

  .auctionbtn button {
    width: 100%;
    background-color: var(--primary-color);
    color: white;
    font-weight: bold;
    font-size: 0.95rem;
    padding: 10px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background 0.3s ease;
  }

  .auctionbtn button:hover {
    background-color: #150030;
  }

  .todetail {
    text-decoration: none;
    color: inherit;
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
    .image-card img.art-image {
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
include "include/user-header.php"; ?>
<body>
    <div class="margin" style="height:19vh;">

        </div>
    <div class="body">
        <?php
            include("include/connect.php");

            // Admin login check
            // if (!isset($_SESSION['admin_email'])) {
            //     echo "Access denied. Please log in as admin.";
            //     exit;
            // }

            // Query to join request and user based on user_email
            $query = "SELECT 
                artworks_tbl.*, 
                users_tbl.name AS artist_name, 
                users_tbl.profile_image AS artist_image, 
                art_type_tbl.art_type AS art_type_name,
                art_medium_tbl.art_medium AS art_medium_name
            FROM 
                artworks_tbl
            JOIN 
                artists_tbl ON artworks_tbl.artist_id = artists_tbl.artist_id
            JOIN 
                users_tbl ON artists_tbl.user_id = users_tbl.user_id
            JOIN 
                art_type_tbl ON artworks_tbl.art_type = art_type_tbl.art_type_id
            JOIN 
                art_medium_tbl ON artworks_tbl.art_medium = art_medium_tbl.art_medium_id
            WHERE users_tbl.email='$email';
                            ";

            $result = mysqli_query($connect, $query);

            if (mysqli_num_rows($result) > 0) {
                echo "<div class='artwork-body'>";
while ($row = mysqli_fetch_assoc($result)) {
    echo "
    <div class='image-card'>

      <a href='artwork-details.php?id={$row['artwork_id']}' class='todetail'>
        <img src='artwork_images/{$row['image_url']}' alt='artwork-img' class='art-image'>
      </a>
      <div class='artwork-details'>
        <div class='artist-name'>
          <img src='profile_images/{$row['artist_image']}' alt='artist'>
          <h4>{$row['artist_name']}</h4>
        </div>
        <div class='art-content'>
          <h3>{$row['title']}</h3>
          <p>
            Dimensions: {$row['dimensions']}<br>
            Status: {$row['status']}<br>
            Price: {$row['price']}\$
          </p>
        </div>";
        if($row['status']!=='auction'&& $row['status']!=='sold')
        {echo"
        <div class='auctionbtn'>
          <button onclick='openModal({$row['artwork_id']})'>Host Auction</button>
        </div>
      ";}
      else{
        echo"
        <div class='auctionbtn'>
          <button disabled >{$row['status']}</button>
        </div>
      ";
      }
   echo "</div></div>";
}
echo "</div>";

            } else {
                echo "<div class='message'><p>No Artwork Found</p></div>";
            }
        ?>
</body>
</html>
