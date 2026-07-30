<?php
  session_start();
  if(!isset($_SESSION['email'])){
    header("location:login.php");
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>auctions</title>
  <style>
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
  </style>
</head>
<body>
  <div class="margin"></div>
  <div class="filter-tabs" id="filterTabs">
        <a href="auctions.php?filter=all">All</a>
        <a href="auctions.php?filter=active">Active</a>
        <a href="auctions.php?filter=upcoming">Upcoming</a>
        <a href="auctions.php?filter=closed">Closed</a>
    </div>
</body>
</html>
<?php
$email=$_SESSION['email'];
include("include/connect.php");
 include("include/user-header.php");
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
  echo "<p>No  auctions available right now.</p>";
}
echo "<div class='body'>";
while ($row = mysqli_fetch_assoc($result)) {
  $auction_id = $row['auction_id'];
  $artwork_id = $row['artwork_id'];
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
if($now > $end & ($filter=='all'||$filter=='closed')){
    $bid_result=mysqli_query($connect,"SELECT higher_bid as high_bid  FROM auction_tbl WHERE auction_id='$auction_id';");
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
  <input type='hidden' name='title' value='$title'>
  <input type='hidden' name='image' value='$artwork_img'>
  <input type='hidden' name='artwork_id' value='$artwork_id'>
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

?>

