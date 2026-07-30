<?php
session_start();
$artist_id='';
if(isset($_GET['artist_id'])){
    $artist_id=$_GET['artist_id'];
}

include("include/connect.php");
if(isset($_POST['submit'])){
    $email=$_SESSION['email'];
    $artist_id=$_POST['artist_id'];
    $comment=$_POST['comment'];
    $query="INSERT INTO artist_reviews(artist_id,comment,reviewer_email)
    VALUES('$artist_id','$comment','$email')";
    mysqli_query($connect,$query);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Artist Profile</title>
    <link rel="stylesheet" href="font awesome\css\fontawesome.min.css">
    <style>
        p{
            font-size:2rem;
        }
        .profile-container {
            max-width: 1200px;
            margin: auto;
            padding: 1.25rem;
        }
        .profile-header {
            display: flex;
            gap: 3rem;
            align-items: center;
            margin: 2rem 5rem;
        }
        .profile-header img {
            width: 300px;
            height: 300px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #230049;
        }
        .profile-header p{
            margin-bottom: .5rem;
        }
        .profile-header strong{
            margin-right: 1rem;
            color: #230049;
        }
        .profile-info {
            flex-grow: 1;
            display: flex;
            flex-direction:column;
            align-items: start;
        }
        .profile-info h2 {
            margin-bottom: .5rem;
        }
        .profile-info p{
            margin-left: 0;
        }
        .rating {
            color: gold;
            font-size: 1.2rem;
        }
        .tagline {
            font-style: italic;
            color: #555;
        }
        .profile-container .about-section {
            margin: 2rem 0;
            padding: 0;
        }
        .section {
            margin-bottom: 3rem;
        }
        .review-card-container{
            display: flex;
            flex-direction: column;
            gap: 1rem;
            padding: 1rem;
        }
        .review-card {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            padding: 1rem;
            border-bottom: 1px solid #ddd;
        }
        .review-card img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }
        .review-card p{
            margin: 0;
            margin-top: 10px;
        }
        .review-content {
            flex-grow: 1;
            display: flex;
            justify-content: start;
            flex-direction:column;
            align-items: start;
        }
        .explore-links a {
            display: inline-block;
            margin-right: 15px;
            padding: 10px 15px;
            border: 1px solid #ccc;
            border-radius: 10px;
            text-decoration: none;
            color: #230049;
        }
        .grid-wrapper img{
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
    font-size: 1rem;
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
    box-shadow: 0 1px 4px rgba(0,0,0,0.9);
    background: white;
    text-align: center;

}

.overlay-icons button:hover {
    scale:1.04;
}
        .grid-wrapper > div:hover img {
    filter: blur(2px);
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
.grid-wrapper a{
    display: block;
}
    .body{
      margin: 0 26px;
      display: flex;
      justify-content: flex-start;
      flex-wrap: wrap;
      gap: 10px;
      
    }
    .auction-card{
      width: 25vw;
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
      font-size:1.25rem;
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
    }.comments-section {
      margin-top: 20px;
    }
    .comment-box {
      
      margin-bottom: 20px;
    }
    .comment-box textarea {
      width: 100%;
      padding: 10px;
      resize: vertical;
      border: 2px solid #230049;
      border-radius: 6px;
      font-family: Arial, Helvetica, sans-serif;
      font-size: .95rem;
    }
    .comment-box button {
     position: relative;
     left: 0;
     bottom: 0;
      padding: 8px 16px;
      background-color: #230049;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    .comment-box button i {
      margin-right: 6px;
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
.modal{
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
.modal-content {
    background: #fff;
    padding: 30px;
    border-radius: 1rem;
    max-width: 500px;
    width: 90%;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
}
.modal img{
    width:300px;
    height: 200px;
}

    </style>
</head>
<body>
    
<?php  
if(isset($_SESSION['email']))
        {
            include"include/user-header.php";
        }
        else{
             include"include/header.php";
        }?>
<div class="margin"></div>
<div class="profile-container">
<?php 
$query="SELECT 
    artists_tbl.*,
    users_tbl.name,
    users_tbl.profile_image
FROM artists_tbl 
JOIN users_tbl ON artists_tbl.user_id = users_tbl.user_id
WHERE artists_tbl.artist_id = '$artist_id';

";
$row='';
$result=mysqli_query($connect,$query);
$total=mysqli_query($connect,"SELECT count(*) as total FROM artworks_tbl WHERE artist_id='$artist_id'");
$total_artwork=mysqli_fetch_assoc($total);
$link=mysqli_query($connect,"SELECT *  FROM artist_social_link WHERE artist_id='$artist_id'");
if(mysqli_num_rows($result)>0){
    $row=mysqli_fetch_assoc($result);
}
?>
    <!-- Header -->
    <div class="profile-header">
        <img src="profile_images/<?= $row['profile_image'] ?>" alt="Artist Image">
        <div class="profile-info">
            <h2 style="color:#230049"><?= $row['name'] ?></h2>
            <p class="tagline"><?= $row['tagline'] ?></p>
            <div class="rating">
            </div>
            <p><strong>City:</strong><?= $row['city'] ?></p>
           <p> <strong>Joined on:</strong> <?= date("d m Y", strtotime( $row['created_at']) )?></p>
            <p><strong>Artworks Submitted: </strong> <?= $total_artwork['total'] ?></p>
             <p><strong>Bio :</strong><?= $row['bio'] ?></p>
            <div class="social-links">
                <?php while($links=mysqli_fetch_assoc($link)) {?>
                    <p><strong><?= $links['platform'] ?> : </strong><a href="<?= $links['link'] ?>" target="_blank" style="margin-right: 10px;color: #230049;"><?= $links['link'] ?></a></p>
                    
                <?php } ?>
            </div>
        </div>
    </div>


    <!-- Artworks Grid -->
    <div class="section" id="artworksGrid">
        <h3  style="width:100%; background-color: #230049; color: #fff; text-align: center;padding: 10px 0; margin: 100px 2px 50px;">Artworks</h3>
       <?php
        $query = "SELECT * FROM artworks_tbl WHERE artist_id='$artist_id'";
        $result = mysqli_query($connect, $query);
        if(mysqli_num_rows($result)>0){


        echo "<div class='grid-wrapper'>";
        while($row = mysqli_fetch_assoc($result)){
           

                $title = htmlspecialchars($row['title']);
        $price = number_format($row['price']);
        $status = ucfirst($row['status']); // e.g., Available, Sold
        $image = $row['image_url'];
        $orientationClass = '';

        if ($row['orientation'] === 'Portrait') $orientationClass = 'tall';
        else if ($row['orientation'] === 'Landscape') $orientationClass = 'wide';
        else if ($row['orientation'] === 'square') $orientationClass = 'big';

        echo "
<div class='$orientationClass' >
    <img src='artwork_images/$image' alt='artwork image'>
    
<div class='overlay-container'>
    <div class='overlay-icons'>
                         
";
if(isset($_SESSION['email'])){
     $favorit_result=mysqli_query($connect,"SELECT favorites.* FROM favorites  JOIN users_tbl ON favorites.
    user_id=users_tbl.user_id WHERE users_tbl.email='$email' AND favorites.artwork_id={$row['artwork_id']}");

    if($row['status'] != 'sold'&& $row['status'] != 'auction')
   { echo "<button title='Add to Cart' onclick=\"confirmOrder(
  '{$row['artwork_id']}',
  '{$row['title']}',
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
                        <button type='submit' name='add-favorit'><i class='far fa-heart'></i></button>
                    </form>";
                }
} 
        
    echo"    <button  onclick=\"window.location.href='artwork-detail.php?id={$row['artwork_id']}'\"><i class='fa fa-info-circle' ></i></button>
</div>
    
    <div class='overlay-info'>
        <strong style='padding:10px'>$title</strong><br>
        <span>Status: $status</span><br>
        <span>Price: $price\$</span>
    </div>
</div>
</div>

";

    }
    echo "</div>
            

    ";
}

?>
    </div>

    <!-- Auction Timeline -->
    <div class="section" id="auctionTimeline">
        <h3 style="width:100%; background-color: #230049; color: #fff; text-align: center;padding: 10px 0; margin: 100px 2px 50px;">Auctions</h3>
          <div class="filter-tabs" id="filterTabs">
        <a href="artist_profile.php?filter=all">All</a>
        <a href="artist_profile.php?filter=active">Active</a>
        <a href="artist_profile.php?filter=upcoming">Upcoming</a>
        <a href="artist_profile.php?filter=closed">Closed</a>
    </div>
        <?php
        $filter='all';
if(isset($_GET['filter']))
$filter=$_GET['filter'];
        $now = date("Y-m-d H:i:s");
        $query = "SELECT auction_request_tbl.* ,artworks_tbl.* ,users_tbl.name,users_tbl.profile_image,auction_tbl.auction_status as auction_status
FROM auction_request_tbl JOIN artworks_tbl
          ON auction_request_tbl.artwork_id=artworks_tbl.artwork_id
          JOIN users_tbl
          ON auction_request_tbl.email=users_tbl.email
          JOIN auction_tbl
          ON auction_request_tbl.auction_id=auction_tbl.auction_id
          AND auction_request_tbl.status='accepted'
          WHERE artworks_tbl.artist_id='$artist_id'";
$result = mysqli_query($connect, $query);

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
  
$endTimestamp = strtotime($row['end_time']) * 1000;
  $nowTime = time();
  $timeLeft = $endTimestamp - $nowTime;
if($now > $end & ($filter=='all'||$filter=='closed')){
    $bid_result=mysqli_query($connect,"SELECT max(bid_amount) as high_bid FROM bids_tbl WHERE auction_id='$auction_id';");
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
  else if ($now >=$start & $now <= $end & ($filter=='all'||$filter=='active')) {
    $timerId = "countdown_" . $auction_id; // unique ID for this auction timer
    $bid_result=mysqli_query($connect,"SELECT max(bid_amount) as high_bid FROM bids_tbl;");
    $user_bid_result=mysqli_query($connect,"SELECT max(bids_tbl.bid_amount) as user_high_bid FROM bids_tbl JOIN users_tbl ON bids_tbl.user_id=users_tbl.user_id WHERE users_tbl.email='$email';");
    $bid=mysqli_fetch_assoc($bid_result);
    $user_bid=mysqli_fetch_assoc($user_bid_result);
        echo"<div class='auction-card'>
    <!-- Artwork Image -->
    <img src='artwork_images/$artwork_img' alt='Artwork' class='artwork-img' >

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
        <p ><strong>Current Bid :</strong> {$bid['high_bid']}</p>";
        if($user_bid['user_high_bid']==$bid['high_bid']){
          echo"
        <p style='color:green;'><strong>Your Bid :</strong> {$user_bid['user_high_bid']}</p>";
        }
        else{
          echo"
        <p '><strong>Your Bid :</strong> {$user_bid['user_high_bid']}</p>";
        }
         echo" <div id='$timerId' class='timer'></div>
        <form action='auction.php' method='post' enctype='multipart/form-data'>
        <input type='submit' name='submit' value='Join Auction'>
        <input type='hidden' name='auction_id' value='{$auction_id}'>
        </form>
    </div></div>
</div>
"; 

    echo "
    <script>
    (function countdown() {
      const endTime =  $endTimestamp * 1000;

      const timerId = '$timerId';

      function update() {
        const now = new Date().getTime();
        const distance = endTime - now;

        const el = document.getElementById(timerId);
        if (!el) return;

        if (distance <= 0) {
          el.innerHTML = 'Expired';
          clearInterval(interval);
          return;
        }

        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        el.innerHTML = 'Ends in: ' + hours + 'h ' + minutes + 'm ' + seconds + 's';
      }

      update(); // Initial call
      const interval = setInterval(update, 1000);
    })();
    </script>";
}

}
echo "</div >";

?>
    </div>

    <!-- Reviews -->
     
    <div class="section" id="reviews">
        <h3 style="width:100%; background-color: #230049; color: #fff; text-align: center;padding: 10px 0; margin: 100px 2px 50px;">Reviews</h3>
        <?php if(isset($_SESSION['email'])){?>
        <div class="comments-section">
        <div class="comment-box">
          <form method="post" action="artist_profile.php" enctype="multipart/form-data">
            <input type="hidden" name="artist_id" value="<?php echo $artist_id;?>"> 
            <textarea name="comment" placeholder="Add your comment or review..." required></textarea>
            <button type="submit" name="submit"><i class="fas fa-paper-plane"></i> Post Comment</button>
          </form>
        </div><?php }?>
        <!-- Example Review Card -->
        <div class="review-card-container">
        <?php
            $query = "SELECT artist_reviews.* ,users_tbl.* FROM artist_reviews JOIN users_tbl ON artist_reviews.reviewer_email=users_tbl.email WHERE artist_reviews.artist_id='$artist_id'";
            $review = mysqli_query($connect, $query);        

            if(mysqli_num_rows($review)>0){
        while($reviews = mysqli_fetch_assoc($review)){
            echo "<div class='review-card'><img src='profile_images/{$reviews['profile_image']}' alt='User'>
            <div class='review-content'>
                <strong>{$reviews['name']}</strong>
                <p>{$reviews['comment']}</p>
           </div> </div>";
       
        }
    }
            ?>
    </div>



</div>
</div>
</div>
<?php include "include/footer.php"; ?>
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

  <button type='submit' name='confirm' style="background-color:#230049; width:100%;color:white;height:30px;margin: 10px 0;cursor:pointer;">Confirm</button>
  <button type='button' onclick='closeModal()' style="background-color:#230049; width:100%;color:white;height:30px;margin: 10px 0;cursor:pointer;">Cancel</button>
</form>

  </div>
</div>
</body>
</html>
