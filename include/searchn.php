<?php
    session_start();
    if(isset($_SESSION['email'])){
        include "include/user-header.php";
    }
    else{
        include "include/header.php";
    }
    $search=$_POST['search'];
    $email=$_SESSION['email'];

    $query1 = "SELECT artworks_tbl.*,art_type_tbl.art_type,art_medium_tbl.art_medium ,users_tbl.name,artists_tbl.city FROM artworks_tbl
    JOIN artists_tbl ON  artists_tbl.artist_id=artworks_tbl.artist_id
    JOIN users_tbl ON  users_tbl.user_id=artists_tbl.user_id
    JOIN art_type_tbl ON  artworks_tbl.art_type=art_type_tbl.art_type_id
    JOIN art_medium_tbl ON  artworks_tbl.art_medium=art_medium_tbl.art_medium_id
    WHERE users_tbl.name LIKE '%$search%' OR artworks_tbl.title LIKE '%$search%' OR artworks_tbl.description LIKE '%$search%' OR artists_tbl.city LIKE '%$search%' OR artworks_tbl.orientation LIKE '%$search%' OR art_type_tbl.art_type LIKE '%$search%' OR art_medium_tbl.art_medium LIKE '%$search%';";

    $query2 = "SELECT users_tbl.*,artists_tbl.* FROM users_tbl
    JOIN artists_tbl ON  users_tbl.user_id=artists_tbl.user_id
    WHERE users_tbl.name LIKE '%$search%' OR artists_tbl.bio LIKE '%$search%' OR artists_tbl.city LIKE '%$search%' OR artists_tbl.tagline LIKE '%$search%';
    "; 

    $query3 = "SELECT auction_tbl.*,auction_request_tbl.* FROM auction_tbl JOIN auction_request_tbl ON auction_request_tbl.auction_id=auction_tbl.auction_id WHERE auction_status LIKE '%search%' OR auction_request_tbl.start_time LIKE '%$search%' OR auction_request_tbl.end_time LIKE '%$search%' OR 'auction' LIKE '%$search%';
    "; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="font awesome\css\fontawesome.min.css">
    <title>Document</title>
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

/* Top-left icons */.overlay-icons {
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
    background: white;
    text-align: center;
    transition: all .3s;

}

.overlay-icons button:hover {
    scale:1.05;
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
.filter-tabs {
    display: flex;
    gap: 1rem;
    margin: 2rem 0 1rem;
    overflow-x: auto;
    width: 100%;
    height: 10vh;
    overflow: auto;
    margin: 10px auto;
    border-radius: 10px;
    position: relative; /* important for stacking */
    z-index: 0;
}
.filter-tabs a {
    padding: 10px 80px;
    width: 500px;
    border: none;
    background: #eee;
    border-radius: 10px;
    cursor: pointer;
    text-decoration: none;
    font-size: 1rem;
    font-weight: bold;
    transition: all 0.8s ease;
    z-index: 0;
    color: #230049;
}
.filter-tabs a:valid{
    background: #230049;
    color: white;
}
.modal{
    display: none;
   
      background: rgba(0,0,0,0.5);
      justify-content: center;
      align-items: center;
      z-index: 10000;
}
.modal-content {
      background: #fff;
      padding: 50px;
      border-radius: 1rem;
      max-width: 400px;
      width: 100%;
      text-align: center;
    }
.modal img{
    width:300px;
    height: 200px;
}
.body {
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
    padding: 15px;
    color: var(--primary-color);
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
    opacity: 0;
    transform: translateY(10px);
    transition: opacity 0.3s ease, transform 0.3s ease;
  }

  .image-card:hover .artworkbtn {
    opacity: 1;
    transform: translateY(0);
  }

  .artworkbtn button {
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

  .artworkbtn button:hover {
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
   .body{
      margin: 0 26px;
      display: flex;
      justify-content: flex-start;
      flex-wrap: wrap;
      gap: 10px;
      
    }
  
    .auction-card{
      min-width: 305px;
      width: 305px;
      border-radius:1.25rem ;
      box-shadow: 0 0 5px #230049;
      margin: 5px;

    }
    .artist-profile{
      display: flex;
      justify-content: flex-start;
      gap: 20px;
    }
    .artwork-img{
      width: 100%;
      object-fit: cover;
      height: 250px;
      border-radius:1.25rem 1.25rem 0 0 ;
    }
    .profile-image{
      width: 50px;
      height: 50px;
      border-radius: 50%;
    }
   
    p{
      color:rgb(36, 36, 36);
      font-size:0.85rem;
      margin-left: 15%;
      margin-top: 5px;
    }
    .timer{
      margin: 10px;
      font-weight: bold; 
      color:rgb(173, 0, 0);
      font-size: 1rem;;
      margin-left: 15%;
    }
    form input[type='submit']{
      display: inline-block;
      background-color: #230049;
      color: white;
      text-decoration: none;
      padding: 10px 16px;
      border-radius: 8px;
      text-align: center;
      width: 100%;
      margin-top: 10px;
    }
    .artist-nam{
      display: flex;
      flex-direction: column;
      gap: 5px;
      justify-content: flex-start;
    }
    .artist-nam div{
      font-size: 1rem;
      color: #230049;
      font-weight: bold;
    }
    .detail{
      margin-top: 15px;
    }
    .filter-tabs {
    display: flex;
    gap: 1rem;
    margin: 1.5rem 0 0rem;
    overflow-x: auto;
    width: 100%;
    height: 15vh;
    overflow: hidden;
    border-radius: 10px;
    position: relative; /* important for stacking */
    z-index: 0;
}
.filter-tabs a {
    padding: 22px 80px;
    width: 500px;
    border: none;
    color: #230049;
    background: #eee;
    border-radius: 10px;
    cursor: pointer;
    text-decoration: none;
    font-size: 1rem;
    font-weight: bold;
    transition: all 0.8s ease;
    z-index: 0;
    text-align: center;
    height: 60px;
    box-shadow: 2px 2px 5px rgb(150, 150, 150);
}
.filter-tabs a:valid{
    background: #230049;
    color: white;
}
.artwork{
    width: 100%;
    padding: 10px 100px;
    text-align: center;
    background-color: #230049;
    color:white;
    font-weight: bold;
    font-size: 1.5rem;
    margin-bottom: 20px;
}
.not-found{
    height: 100%;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    font-weight: bold;
    color:rgb(228, 228, 228);

}
    </style>
</head>
<body>
    <div class='margin'></div>
    <div class='filter-tabs' id='filterTabs'>
        <a class='active' href='search.php?filter=all'>All</a>
        <a href='search.php?filter=artwork'>Artwork</a>
        <a href='search.php?filter=auctions'>Auctions</a>
        <a href='search.php?filter=artist'>Artists</a>
    </div>
    <div class="artwork">ARTWORK</div>
    <?php

        $result = mysqli_query($connect, $query1);
        if(mysqli_num_rows($result)>0){

            echo "<div class='grid-wrapper'>";
            while($row = mysqli_fetch_assoc($result)){
                    $favorit_result=mysqli_query($connect,"SELECT favorites.* FROM favorites  JOIN users_tbl ON favorites.user_id=users_tbl.user_id WHERE users_tbl.email='$email' AND favorites.artwork_id={$row['artwork_id']}");
             $title = htmlspecialchars($row['title']);
            $price = number_format($row['price']);
            $status = ucfirst($row['status']); // e.g., Available, Sold
            $image = $row['image_url'];
            $artwork_id = $row['artwork_id'];
            $orientationClass = '';

            if ($row['orientation'] === 'Portrait') $orientationClass = 'tall';
            else if ($row['orientation'] === 'Landscape') $orientationClass = 'wide';
            else if ($row['orientation'] === 'square') $orientationClass = 'big';

            echo "
            <div class='$orientationClass'>
                <img src='artwork_images/$image' alt='artwork image'>   
                <div class='overlay-container'>
                    <div class='overlay-icons'>                 
                    <button title='Add to Cart' onclick='confirmOrder()'><i class='fas fa-shopping-cart' ></i></button>";
                    if (mysqli_num_rows($favorit_result) == 1) {
                        echo "
                        <form action='favorite.php' method='POST'>
                            <input type='hidden' name='artwork_id' value='{$row['artwork_id']}'>
                            <button type='submit'><i class='fas fa-heart'></i></button>
                        </form>";
                    } 
                    else {
                        echo "
                        <form action='favorite.php' method='POST'>
                            <input type='hidden' name='artwork_id' value='{$row['artwork_id']}'>
                            <button type='submit'><i class='far fa-heart'></i></button>
                        </form>";
                    }
            echo"</div>
                <div class='overlay-info'>
                    <strong style='padding:20px'>$title</strong><br>
                    <span>Status: $status</span><br>
                    <span>Price: Rs $price</span>
                </div>
            </div>
            </div>
            <div class='modal' id='bidModal' style='display:none; position: fixed;
                top: 0; left: 0;
                width: 100%; height: 100%;' >
                <div class='modal-content'>
                <h3>Confirm Your Order</h3>
                <form id='confirmOrder' action='add-to-cart.php' method='post' enctype='multipart/form-data'>
                    <input type='hidden' name='artwork_id' value='{$artwork_id}'>
                    <input type='hidden' name='price' value='{$row['price']}'>
                    <img src='artwork_images/{$row['image_url']}' alt='images of artwork'>
                    <p>Artwork Title : <span id='modal-highest'>{$row['title']}</span></p>
                    <p>Art Type : <span id='modal-highest'>{$row['art_type']}</span></p>
                    <p>Art Medium : <span id='modal-highest'>{$row['art_medium']}</span></p>
                    <p>Dimensions : <span id='modal-highest'>{$row['dimensions']}</span></p>
                    <p>Price :  <span id='modal-increment'></span>$.{$row['price']}</p>
                    <button type='submit' name='confirm'>Confirm</button>
                    <button type='button' onclick='closeModal()'>Cancel</button>
                </form>
                </div>
            </div>
            ";

                }
                echo "</div>
                
                ";
        }
        else{
            echo "<div class='not-found'> No Results
            </div>";
        }
        
    ?>
    <div class="artwork">AUCTIONS</div>
    <?php
    $result = mysqli_query($connect, $query2);
if(mysqli_num_rows($result)>0){


$now = date("Y-m-d H:i:s");

$query = "SELECT auction_request_tbl.* ,artworks_tbl.* ,artists_tbl.*,users_tbl.name,users_tbl.profile_image,auction_tbl.auction_status as auction_status
FROM auction_request_tbl JOIN artworks_tbl
          ON auction_request_tbl.artwork_id=artworks_tbl.artwork_id
          JOIN users_tbl
          ON auction_request_tbl.email=users_tbl.email
          JOIN artists_tbl
          ON artworks_tbl.artist_id=artists_tbl.artist_id
          JOIN auction_tbl
          ON auction_request_tbl.auction_id=auction_tbl.auction_id
          AND auction_request_tbl.status='accepted'";
$result = mysqli_query($connect, $query);
$filter='all';
if(isset($_GET['filter']))
$filter=$_GET['filter'];
if (mysqli_num_rows($result) == 0) {
  echo "<p>No ongoing auctions available right now.</p>";
}
echo "<div class='body'>";
while ($row = mysqli_fetch_assoc($result)) {
  $auction_id = $row['auction_id'];
  $artwork_img = $row['image_url'];//htmlspecialchars($row['artwork_title']);
  $artist = $row['name'];
  $end = $row['end_time'];
  $start = $row['start_time'];
  $artist_img = $row['profile_image'];
  $minInc = $row['minimum_increment'];
  $startPrice = $row['starting_bid'];
  $status = $row['auction_status'];
  $title = htmlspecialchars($row['title']);
  
  // Countdown logic


$endTimestamp = gmdate('Y-m-d\TH:i:s\Z', strtotime($row['end_time']));

if($now > $end & ($filter=='all'||$filter=='closed')){
    $bid_result=mysqli_query($connect,"SELECT max(bid_amount) as high_bid  FROM bids_tbl WHERE auction_id='$auction_id';");
    $user_bid_result=mysqli_query($connect,"SELECT users_tbl.name  FROM users_tbl join auction_tbl on users_tbl.user_id=auction_tbl.higher_bidder_id WHERE auction_tbl.auction_id='$auction_id';"); 
    $bid=mysqli_fetch_assoc($bid_result);
    $user_bid=mysqli_fetch_assoc($user_bid_result);
    echo"<div class='auction-card'>
    <!-- Artwork Image -->
    <img src='artwork_images/$artwork_img' alt='Artwork' class='artwork-img' '>

    <!-- Content -->
    <div style='padding: 15px;'>
        <!-- Artist Info -->
        <div class='artist-profile'>
            <div><img src='profile_images/$artist_img' alt='Artist' class='profile-image'></div>
            <div class='artist-nam'>
                <div>$artist</div>
                <div style='font-size: 15px;color: #666;'>{$title}</div>
            </div>
        </div >
        <div class='detail'>
        <p '><strong>Start at :</strong> {$start}</p>
        <p ><strong>Ends at :</strong> {$end} </p> 
    <p ><strong>Higher Bid :</strong> {$bid['high_bid']} </p>
    <p ><strong>Winner :</strong> ";if($user_bid)echo $user_bid['name'];  else echo " "; echo "</p>
        </div>
    </div>
</div>
";    

}
  else if($now < $start & ($filter=='all'||$filter=='upcoming')){
    
    echo"<div class='auction-card
'>
    <!-- Artwork Image -->
    <img src='artwork_images/$artwork_img' alt='Artwork' class='artwork-img' '>

    <!-- Content -->
    <div style='padding: 15px;'>
        <!-- Artist Info -->
        <div class='artist-profile'>
            <div><img src='profile_images/$artist_img' alt='Artist' class='profile-image'></div>
            <div class='artist-nam'>
                <div>$artist</div>
                <div style='font-size: 15px;color: #666;'>{$title}</div>
            </div>
        </div >
        <div class='detail'>
        <p '><strong>Start at :</strong> {$start}</p>
        <p ><strong>Ends at :</strong> {$end} </p> 
    <p ><strong>Starting Bid :</strong> {$startPrice} </p>
    <p ><strong>Minimum Increment :</strong> {$minInc} </p>
        </div>
    </div>
</div>
";      

  }
  else if ($now >= $start && $now <= $end && ($filter == 'all' || $filter == 'active')) {
    
    $timerId = "countdown_" . $auction_id;
    $winner_result = mysqli_query($connect, "SELECT user_id, MAX(bid_amount) as high_bid FROM bids_tbl WHERE auction_id = '$auction_id'");
    $winner_data = mysqli_fetch_assoc($winner_result);
    $high_bid = $winner_data['high_bid'] ?? $startPrice;

    $user_bid_result = mysqli_query($connect, "SELECT MAX(bids_tbl.bid_amount) as user_high_bid 
      FROM bids_tbl 
      JOIN users_tbl ON bids_tbl.user_id = users_tbl.user_id 
      WHERE users_tbl.email='$email' AND bids_tbl.auction_id='$auction_id'");
    $user_bid = mysqli_fetch_assoc($user_bid_result);
    $user_high_bid = $user_bid['user_high_bid'] ?? 0;

    echo "
    <div class='auction-card'>
      <img src='artwork_images/$artwork_img' alt='Artwork' class='artwork-img'>
      <div style='padding: 15px;'>
        <div class='artist-profile'>
          <img src='profile_images/$artist_img' alt='Artist' class='profile-image'>
          <div class='artist-nam'>
            <div>$artist</div>
            <div style='font-size: 15px;color: #666;'>$title</div>
          </div>
        </div>
        <div class='detail'>
          <p><strong>Current Bid:</strong> $high_bid</p>";

    if ($user_high_bid == $high_bid) {
        echo "<p style='color:green;'><strong>Your Bid:</strong> $user_high_bid</p>";
    } else {
        echo "<p><strong>Your Bid:</strong> $user_high_bid</p>";
    }
    
    echo "
      <form id='winnerForm_$auction_id' action='auction_winner.php' method='post' style='display:none;'>
  <input type='hidden' name='auction_id' value='$auction_id'>
  <input type='hidden' name='artist_id' value='{$row['artist_id']}'>
  <input type='hidden' name='higher_bidder_id' id='winner_bidder_$auction_id'>
  <input type='hidden' name='high_bid' id='winner_bid_$auction_id'>
</form>
          <div id='$timerId' class='timer'></div>
          <form action='auction.php' method='post'>
            <input type='submit' name='submit' value='Join Auction'>
            <input type='hidden' name='auction_id' value='$auction_id'>
          </form>
        </div>
      </div>
    </div>

    <script>
      (function countdown() {
        const endTime = new Date('$endTimestamp').getTime();
        const timerId = '$timerId';
        const auctionId = '$auction_id';
        const formId = 'winnerForm_' + auctionId;

        function update() {
          const now = new Date().getTime();
          const distance = endTime - now;

          const el = document.getElementById(timerId);
          if (!el) return;

          if (distance <= 0) {
            el.innerHTML = 'Expired';
            clearInterval(interval);
            fetch('get_winner_info.php?auction_id=' + auctionId)
        .then(res => res.json())
        .then(data => {
          if (data) {
            document.getElementById('winner_bid_' + auctionId).value = data.high_bid;
            document.getElementById('winner_bidder_' + auctionId).value = data.user_id;

            document.getElementById(formId).submit();
          }
        });
            return;
          }

          const days = Math.floor(distance / (1000 * 60 * 60 * 24));
          const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
          const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
          const seconds = Math.floor((distance % (1000 * 60)) / 1000);

          el.innerHTML = 'Ends in: ' + days + 'd ' + hours + 'h ' + minutes + 'm ' + seconds + 's';
        }

        update();
        const interval = setInterval(update, 1000);
      })();
    </script>
    ";
}

}
echo "</div >";
}
    ?>
    <div class="artwork">ARTISTS</div>
    <?php
        $result = mysqli_query($connect, $query2);
if(mysqli_num_rows($result)>0){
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
              echo "<div class='body'>";
              while ($row = mysqli_fetch_assoc($result)) {
                  echo "
                  <div class='image-card'>
                      <img src='profile_images/{$row['artist_image']}' alt='artist'>
                      <div class='artists-details'>
                          <h4>{$row['artist_name']}</h4>
                          <p>
                              <div style='margin-bottom:2px;'><strong >Email:</strong> {$row['email']}</div>
                              <div><strong>Bio:</strong> {$row['bio']}</div>
                          </p>
                      </div>
                      <div class='artworkbtn'>
                      <form action='artist_profile.php' method='POST' enctype='multipart/form-data' >
                      <input type='hidden' name='artist_id' value='{$row['artist_id']}'>
                      <button>View Profile</button>
                      </form>'
                      </div>
                  </div>";
              }
              echo "</div>";
              } 
              else{
                  echo "<script> alert('No Artwork Found');</script>";
              }
            }

    include "include/footer.php";
    ?>
</body>
</html>