<?php
$email="";
if (session_status() !== PHP_SESSION_NONE) {
    session_start();
    $email=$_SESSION['email'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
      *{
        font-family:sans-serif;
      }
    .artwork{
    width: 100%;
    padding: 20px 0px;
    text-align: center;
    background-color: #230049;
    color:white;
    font-weight: bold;
    font-size: 1.8rem;
    margin-bottom: 20px;
}
.bar{
    width: 100%;
    padding: 10px 0px;
    text-align: center;
    background-color:rgb(58, 16, 97);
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
        #artwork img{
           
            height: auto;
            vertical-align: middle;
            display: inline-block;
        }
        #artwork .grid-wrapper > div {
            display: flex;
            justify-content: flex-start;
            align-items: center;
            position: relative;
    overflow: hidden;
    border-radius: 6px;
        }
        #artwork .grid-wrapper > div > img{
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 5px;
            box-shadow: 3px 3px 6px rgb(119, 119, 119);
        }
       #artwork  .grid-wrapper:has(> div:only-child) {
  justify-content: flex-start;
}

 #artwork .grid-wrapper:has(> div:only-child) > div  {
  width: 300px; /* or any fixed size */
  height: auto; /* preserve aspect ratio */
  /* grid-column: auto !important;
  grid-row: auto !important; */
}

      #artwork .grid-wrapper{
            display: grid;
            grid-gap: 10px;
            grid-template-columns: repeat(auto-fit,minmax(200px,1fr));
            grid-auto-rows: 200px;
            grid-auto-columns: 300px;
            grid-auto-flow: dense;
            margin: 50px 20px;
        }
        #artwork .grid-wrapper > div:hover img {
    filter: blur(2px);
    transform: scale(1.02);
    transition: 0.3s ease;
}

/* Overlay text container */
#artwork .overlay-container {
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
#artwork .overlay-info{
    color: white;
    font-size: 1.2rem;
    position: absolute;
    bottom: 10px;
    left: 5px;
}
#artwork .overlay-info span{
    color:rgb(211, 211, 211);
    font-size: 1rem;
    margin-top: 2px;
}
#artwork .grid-wrapper > div:hover .overlay-container {
    opacity: 1;
    transform: translateY(0);
}

/* Top-left icons */#artwork .overlay-icons {
    position: absolute;
    top: 30px;
    right: 30px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    opacity: 0;
    transition: 0.3s ease;
}

#artwork .grid-wrapper > div:hover .overlay-icons {
    opacity: 1;
}

#artwork .overlay-icons button {
    display: flex;
    align-items: center;
    justify-content: center;
    color: #230049;
    border: none;
    padding: 10px;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 1.5rem;
    background: white;
    text-align: center;
    transition: all .3s;

}

#artwork .overlay-icons button:hover {
    scale:1.05;
}

    #artwork .grid-wrapper > div:hover img {
    filter: blur(2px);
    transform: scale(1.02);
    transition: 0.3s ease;
}
        #artwork .grid-wrapper .wide{
            grid-column: span 2;
        }
        #artwork .grid-wrapper .tall{
            grid-row: span 2;
        }
        #artwork .grid-wrapper .big{
            grid-column: span 2;
            grid-row: span 2;
        }
        #artwork .grid-wrapper .normal{
            grid-column: span 1;
            grid-row: span 1;
        }

#artwork .modal{
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    height: 100vh;
    width: 100vw;
    background: rgba(0, 0, 0, 0.5);
    justify-content: center;
    align-items: center;
    z-index: 10000;
}
#artwork .modal-content {
    background: #fff;
    padding: 30px;
    border-radius: 1rem;
    max-width: 500px;
    width: 90%;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
}
#artwork .modal img{
    width:300px;
    height: 200px;
}
.body{
      margin: 0 26px;
      display: flex;
      justify-content: center;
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
    padding: 1rem 1rem 0;
    display: flex;
    flex-direction: column;
    gap: 2px;
  }
  .artists-details {
    margin: 0;
  }
  .art-content h3 {
    margin: 0;
    font-size: 1rem;
    font-weight: bold;
  }

  .art-content p {
    margin: 5px 0;
    font-size: 0.95rem;
    color: #333;
  }

  .artworkbtn {
    /* margin-top: 2px; */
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
    background-color: #150030;
    color: white;
    font-weight: bold;
    font-size: 0.95rem;
    padding: 10px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.3s ease;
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
.not-foun-error{
    width:100%;
    padding: 30px 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size:2rem;
    color:rgb(199, 199, 199);
}
    </style>
</head>
<body>
    <?php
include("include/connect.php");

$q = strtolower(trim($_POST['search']));
$results = [];
$query=$query1=$query2='SELECT * FROM users_tbl WHERE user_id=0';

if (strpos($q, 'upcoming auction') !== false) {
    $today = date('Y-m-d H:i:s');
    $query1 = "SELECT auction_request_tbl.* ,users_tbl.name ,users_tbl.profile_image FROM auction_request_tbl join users_tbl on users_tbl.email=auction_request_tbl.email WHERE start_time > '$today' ORDER BY start_time ASC";
}
else if (strpos($q, 'auction') !== false) {
    $query1 = "SELECT auction_request_tbl.* ,users_tbl.name ,users_tbl.profile_image ,artworks_tbl.*,auction_tbl.* FROM auction_request_tbl join users_tbl on users_tbl.email=auction_request_tbl.email
    join artworks_tbl on artworks_tbl.artwork_id=auction_request_tbl.artwork_id
    join auction_tbl on auction_tbl.auction_id=auction_request_tbl.auction_id
     ";
}
else if (preg_match('/artwork by (.+)/', $q, $matches)) {
    $artist_name = mysqli_real_escape_string($connect, $matches[1]);
    $query = "SELECT a.*,u.name FROM artists_tbl  
              JOIN users_tbl u ON artists_tbl.user_id = u.user_id 
              JOIN artworks_tbl a ON artists_tbl.artist_id = a.artist_id 
              WHERE u.name LIKE '%$artist_name%'";

    $query1="SELECT auction_request_tbl.* ,artworks_tbl.* ,artists_tbl.*,users_tbl.name,users_tbl.profile_image,auction_tbl.auction_status as auction_status
FROM auction_request_tbl JOIN artworks_tbl
          ON auction_request_tbl.artwork_id=artworks_tbl.artwork_id
          JOIN users_tbl
          ON auction_request_tbl.email=users_tbl.email
          JOIN artists_tbl
          ON artworks_tbl.artist_id=artists_tbl.artist_id
          JOIN auction_tbl
          ON auction_request_tbl.auction_id=auction_tbl.auction_id
          AND auction_request_tbl.status='accepted'
          WHERE users_tbl.name LIKE '%$artist_name%'";
}else  if (preg_match('/under (\d+)/', $q, $matches)) {
    $price = (int)$matches[1];
    $query3 = "SELECT * FROM artworks_tbl WHERE price <= $price";
}else  if (preg_match('/after (\w+ \d+)/', $q, $matches)) {
    $date = date('Y-m-d H:i:s', strtotime($matches[1]));
    $query3 = "SELECT * FROM auction_tbl WHERE start_time > '$date'";echo "hellpo";
} else {
    // Generic fallback: search artwork title, artist name, description
    $q = mysqli_real_escape_string($connect, $q);
    $query = "SELECT a.*, u.name ,u.profile_image
FROM artworks_tbl a
JOIN artists_tbl ON a.artist_id = artists_tbl.artist_id
JOIN users_tbl u ON artists_tbl.user_id = u.user_id
LEFT JOIN art_medium_tbl m ON a.art_medium = m.art_medium_id
LEFT JOIN art_type_tbl t ON a.art_type = t.art_type_id
WHERE 
    a.title LIKE '%$q%' OR
    a.description LIKE '%$q%' OR
    m.art_medium LIKE '%$q%' OR
    t.art_type LIKE '%$q%' OR
    u.name LIKE '%$q%' OR
    a.price LIKE '%$q%';
    ";
    $query1="SELECT at.*, aw.*, aw.description, u.name ,u.profile_image ,a.*
    FROM auction_request_tbl at
JOIN artworks_tbl aw ON at.artwork_id = aw.artwork_id
JOIN auction_tbl a ON a.auction_id = at.auction_id
JOIN artists_tbl ON aw.artist_id = artists_tbl.artist_id
JOIN users_tbl u ON artists_tbl.user_id = u.user_id
WHERE 
    
        aw.title LIKE '%$q%' OR
        aw.description LIKE '%$q%' OR
        u.name LIKE '%$q%'

   ;
";
$query2="SELECT users_tbl.*,artists_tbl.*
FROM users_tbl JOIN artists_tbl on users_tbl.user_id=artists_tbl.user_id
WHERE 
        users_tbl.name LIKE '%$q%' OR
        artists_tbl.city LIKE '%$q%' OR
        artists_tbl.bio LIKE '%$q%' OR
        artists_tbl.tagline LIKE '%$q%'
    ;
";
}

$result = mysqli_query($connect, $query);
    $result1 = mysqli_query($connect, $query1);
    $result2 = mysqli_query($connect, $query2);


?>
    <div class="artwork">Search Results</div>
    <?php 
    if(mysqli_num_rows($result)==0 && mysqli_num_rows($result1)==0 && mysqli_num_rows($result2)==0)
    {
        echo "<script> alert('No result Found');</script>";
        header("location:".$_SERVER['HTTP_REFERER']);
    }
    else{
    ?>
    <div class="bar" id="artwork">Artworks</div>
    <div id="artwork">
            <?php
if(mysqli_num_rows($result)>0){


    echo "<div class='grid-wrapper'>";
    while($row = mysqli_fetch_assoc($result)){
         $favorit_result=mysqli_query($connect,"SELECT favorites.* FROM favorites  JOIN users_tbl ON favorites.
    user_id=users_tbl.user_id WHERE users_tbl.email='$email' AND favorites.artwork_id={$row['artwork_id']}");


        $title = htmlspecialchars($row['title']);
$price = number_format($row['price']);
$status = ucfirst($row['status']); // e.g., Available, Sold
$image = $row['image_url'];
$artwork_id = $row['artwork_id'];
$orientationClass = '';

if ($row['orientation'] === 'Portrait') $orientationClass = 'tall';
else if ($row['orientation'] === 'Landscape') $orientationClass = 'wide';
else if ($row['orientation'] === 'square') $orientationClass = 'big';
else if ($row['orientation'] === 'normal') $orientationClass = 'normal';

echo "
<div class='$orientationClass' >
    <img src='artwork_images/$image' alt='artwork image'>
    
<div class='overlay-container'>
    <div class='overlay-icons'>
                         
";
if(isset($_SESSION['email'])){
    if($row['status'] != 'sold'&& $row['status'] != 'auction'){
    echo "<button title='Add to Cart' onclick=\"confirmOrder(
  '{$artwork_id}',
  '{$title}',
  '{$row['image_url']}',
  '{$row['art_type']}',
  '{$row['art_medium']}',
  '{$row['dimensions']}',
  {$row['price']}
)\"><i class='fas fa-shopping-cart' ></i></button>
    ";}
        if (mysqli_num_rows($favorit_result) == 1) {
                    echo "
                    <form action='favorite.php' method='POST'>
                        <input type='hidden' name='artwork_id' value='{$row['artwork_id']}'>
                        <button type='submit' name='add-favorit'><i class='fas fa-heart'></i></button>
                    </form>";
                } else {
                    echo "
                    <form action='favorite.php' method='POST'>
                        <input type='hidden' name='artwork_id' value='{$row['artwork_id']}'>
                        <button type='submit'><i class='far fa-heart'></i></button>
                    </form>";
                }
}
        
    echo"    <button  onclick=\"window.location.href='artwork-detail.php?id={$row['artwork_id']}'\"><i class='fa fa-info-circle' ></i></button>
</div>
    
    <div class='overlay-info'>
        <strong style='padding:10px'>$title</strong><br>
        <span>Status: $status</span><br>
        <span>Price: Rs $price</span>
    </div>
</div>
</div>

";

    }
    echo "</div>
            

    ";
}else{
    echo"<div class='not-foun-error'>no artwork found</div>";
}

?>
<script>
function confirmOrder(id, title, image, type, medium, dimensions, price) {
  document.getElementById('modal-artwork-id').value = id;
  document.getElementById('paypal-item-name').value = title;
  document.getElementById('modal-price').value = price;
  document.getElementById('modal-type-hidden').value = type;
  document.getElementById('modal-medium-hidden').value = medium;
  document.getElementById('modal-dimensions-hidden').value = dimensions;

  // UI display
  document.getElementById('modal-title').textContent = title;
  document.getElementById('modal-price-display').textContent = price;
  document.getElementById('modal-image').src = 'artwork_images/' + image;
  document.getElementById('modal-type').textContent = type;
  document.getElementById('modal-medium').textContent = medium;
  document.getElementById('modal-dimensions').textContent = dimensions;

  document.getElementById('bidModal').style.display = 'flex';
}

function closeModal() {
  document.getElementById('bidModal').style.display = 'none';
}
</script>


<div class='modal' id='bidModal'>
  <div class='modal-content'>
    <h3 style="color:#230049; margin-bottom:20px;">Confirm Your Order</h3>
    <form id='confirmOrderForm' action='register_order.php' method='post'>
  <input type='hidden' name='artwork_id' id='modal-artwork-id'>
  <input type='hidden' name='item_name' id='paypal-item-name'>
  <input type='hidden' name='price' id='modal-price'>
  <input type='hidden' name='type' id='modal-type-hidden'>
  <input type='hidden' name='medium' id='modal-medium-hidden'>
  <input type='hidden' name='dimensions' id='modal-dimensions-hidden'>


  <img id='modal-image' src='' alt='Artwork Image' style="margin-bottom:20px;border:2px solid #230049;border-radius:1rem;">
  <p>Artwork Title: <span id='modal-title' style="margin-left:20px;"></span></p>
  <p>Art Type: <span id='modal-type' style="margin-left:20px;"></span></p>
  <p>Art Medium: <span id='modal-medium' style="margin-left:20px;"></span></p>
  <p>Dimensions: <span id='modal-dimensions' style="margin-left:20px;"></span></p>
  <p>Price: Rs <span id='modal-price-display' style="margin-left:20px;"></span></p>
  Shipping Address :
     <input type="text" name="shipping_address" required style="width:260px;border:2px solid #230049; height:20px;padding:10px 10px;border-radius:3px;" placeholder="Your Address">
  <button type='submit' name='confirm' style="background-color:#230049; width:100%;color:white;height:30px;margin: 10px 0;cursor:pointer;">Confirm</button>
  <button type='button' onclick='closeModal()' style="background-color:#230049; width:100%;color:white;height:30px;margin: 10px 0;cursor:pointer;">Cancel</button>
</form>

  </div>
</div></div>
<? if($result1 != ""){?>
<div class="bar">Auctions</div>
<div id="auction">
    <?php
if (mysqli_num_rows($result1) === 0) {
  echo "<div class='not-foun-error'>no auction found</div>";
}
else{
echo "<div class='body'>";
$now = date("Y-m-d H:i:s");
while ($row = mysqli_fetch_assoc($result1)) {
    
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
  


$endTimestamp = gmdate('Y-m-d\TH:i:s\Z', strtotime($row['end_time']));

if($now > $end ){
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
        <p><strong>Start at :</strong> {$start}</p>
        <p ><strong>Ends at :</strong> {$end} </p> 
    <p ><strong>Higher Bid :</strong> {$bid['high_bid']} </p>
    <p ><strong>Winner :</strong> ";if($user_bid)echo $user_bid['name'];  else echo " "; echo "</p>
        </div>
    </div>
</div>
";    

}
  else if($now < $start){
    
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
  else if ($now >= $start && $now <= $end ) {
    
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
  <input type='hidden' name='title' value='$title'>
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

</div>
<?}?>

<? if($result2!=="") {?>
    <div class="bar">Artists</div>
    <?php
    if (mysqli_num_rows($result2) > 0) {
              echo "<div class='art-body'>";
              while ($row = mysqli_fetch_assoc($result2)) {
                  echo "
                  <div class='image-card'>
                      <img src='profile_images/{$row['profile_image']}' alt='artist'>
                      <div class='artists-details'>
                          <h4 style='margin:0;'>{$row['name']}</h4>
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
                  echo "<div class='not-foun-error'>no artist found</div>";
              }
    ?>

<?}?>
    <?php }
    include "include/footer.php";?>
</body>
</html>
