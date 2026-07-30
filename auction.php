
<?php
session_start();
$auction_id = $_POST['auction_id'];
$err='';
include("include/connect.php");
if(isset($_POST['submit_bid'])){
    $email = $_SESSION['email'];
$auction_id = $_POST['auction_id'];
$user_id =$_POST['user_id'];
$bid_amount = (int) $_POST['bid_amount'];
    $infoQuery = mysqli_query($connect, "
    SELECT MAX(bid_amount) AS highest_bid, ar.minimum_increment
    FROM bids_tbl b
    RIGHT JOIN auction_request_tbl ar ON b.auction_id = ar.auction_id
    WHERE ar.auction_id = '$auction_id'");
$info = mysqli_fetch_assoc($infoQuery);
$highest_bid = (int) $info['highest_bid'];
$min_increment = (int) $info['minimum_increment'];

if ($bid_amount <= $highest_bid || $bid_amount < ($highest_bid + $min_increment)) {
  echo "<script> alert('Bid too low')</script>";
}else{
  mysqli_query($connect, "INSERT INTO bids_tbl(auction_id,user_id,bid_amount) VALUES('$auction_id','$user_id','$bid_amount')");

}




}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Auction Detail</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- <meta http-equiv="refresh" content="1"> -->
  <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
  <style>
    * { box-sizing: border-box; }
    body { margin: 0; font-family: Arial, sans-serif; padding-top: 10vh; }

    .header {
      position: fixed;
      top: 0; left: 0;
      height: 10vh;
      width: 100%;
      background: #230049;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5em;
      z-index: 1000;
    }

    .container {
      display: flex;
      gap: 20px;
      padding: 20px;
    }

    .left, .right {
      flex: 1;
      background: #f9f9f9;
      padding: 20px;
      border-radius: 1rem;
    }

    .left img {
      width: 100%;
      border-radius: 1rem;
    }

    .artist-info {
      display: flex;
      align-items: center;
      margin-top: 15px;
      gap: 10px;
    }

    .artist-info img {
      width: 50px; height: 50px;
      border-radius: 50%;
    }

    .bid-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .highlight {
      background: #d4edda;
      color: #155724;
    }

    .timer {
      color: red;
      font-weight: bold;
    }

    button {
      padding: 8px 16px;
      background: #230049;
      color: white;
      border: none;
      border-radius: .4rem;
      cursor: pointer;
      width: 100%;
      margin: 5px 0;
    }

    /* Modal */
    .modal {
      display: none;
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.5);
      justify-content: center;
      align-items: center;
      z-index: 10000;
    }

    .modal-content {
      background: #fff;
      padding: 20px;
      border-radius: 1rem;
      max-width: 400px;
      width: 100%;
    }
    input[type='number']{
      width: 100%;
      height: 50px;
      border-radius: .5rem;
      padding: 10px;
    }
    input[type='number']:focus{
      box-shadow: 0 0 10px #230049;
      outline:none;
    }
    .error {
      color: red;
    }

    .success {
      color: green;
    }
    span{
      margin-left: 5px;
    }
    .bid-list{
      display: flex;
      flex-direction: column;
      max-height: 300px;
      overflow-y: auto;
      margin-top: 15px;
      border: 1px solid #ccc;
      padding: 10px;
      border-radius: .5rem;
      background: #fff;
      gap: 10px;
    }
    .bid-list img{
      width: 60px;
      height: 60px;
      border-radius: 50%;
      
    }
    .bid-item {
      display: flex;
      justify-content: flex-start;
      align-items: center;
      background: #eee;
      gap: 15px;
      padding: 10px;
    }
    .bid-content{
      display: flex;
      flex-direction: column;
      gap: 5px;
    }
    .err{
      
      color: red;
      
    }
  </style>
</head>
<body>
<?php
$email = $_SESSION['email'];
$query = "SELECT user_id FROM users_tbl WHERE email='$email'";
$result = mysqli_query($connect, $query);
$row = mysqli_fetch_assoc($result);
$user_id=$row['user_id'];
$now = date("Y-m-d H:i:s");
        $query = "SELECT auction_request_tbl.* ,artworks_tbl.* ,users_tbl.name,users_tbl.profile_image,auction_tbl.auction_status as auction_status
FROM auction_request_tbl JOIN artworks_tbl
          ON auction_request_tbl.artwork_id=artworks_tbl.artwork_id
          JOIN users_tbl
          ON auction_request_tbl.email=users_tbl.email
          JOIN auction_tbl
          ON auction_request_tbl.auction_id=auction_tbl.auction_id
          AND auction_request_tbl.status='accepted'
          WHERE auction_request_tbl.auction_id='$auction_id'";
       
$result = mysqli_query($connect, $query);
$row = mysqli_fetch_assoc($result);
$endTimestamp = date('c', strtotime($row['end_time']));
$min_increment = $row['minimum_increment'];
$highestQuery = "SELECT MAX(bid_amount) AS highest_bid, ar.minimum_increment
    FROM bids_tbl b
    RIGHT JOIN auction_request_tbl ar ON b.auction_id = ar.auction_id
    WHERE ar.auction_id = '$auction_id'";
$highestResult = mysqli_query($connect, $highestQuery);
$highest_bid = mysqli_fetch_assoc($highestResult)['highest_bid'] ?? $row['starting_bid'];
$timerId = "countdown_" . $auction_id;

?>
  <div class="header">Auction Details</div>

  <div class="container">
    <!-- LEFT PANEL -->
    <div class="left">
      <img src="artwork_images/<?php echo $row['image_url']; ?>" alt="Artwork">
      <div class="artist-info">
        <img src="profile_images/<?php echo $row['profile_image']; ?>" alt="Artist">
        <div>
          <strong><?php echo $row['name']; ?></strong><br>
          <strong>Title : </strong><?php echo $row['title']; ?><br>
        </div>
      </div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="right">
      <div class="bid-header">
        <h2>Current Bid: <span id="current-bid"> <?php echo "\$$highest_bid"; ?></span></h2>
        <div id="<?php echo $timerId;?>" class="timer" ></div>
    <script>
    (function countdown() {
  const endTime = new Date("<?php echo $endTimestamp; ?>").getTime(); // ISO string to timestamp
  const timerId = "<?php echo $timerId; ?>";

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

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
const seconds = Math.floor((distance % (1000 * 60)) / 1000);

el.innerHTML = 'Ends in: ' + days + 'd ' + hours + 'h ' + minutes + 'm ' + seconds + 's';

      }

      update(); // Initial call
      const interval = setInterval(update, 1000);
    })();
    </script>
      </div>
      <button onclick="openModal()">Place Bid</button>
      <div class="bid-list">
        <?php
            $query = "SELECT bids_tbl.* ,users_tbl.name,users_tbl.profile_image FROM bids_tbl JOIN  users_tbl
          ON bids_tbl.user_id=users_tbl.user_id
          WHERE bids_tbl.auction_id='$auction_id'
          ORDER BY bid_amount DESC";
            $result = mysqli_query($connect, $query);       

            if(mysqli_num_rows($result)>0){
        while($row = mysqli_fetch_assoc($result)){?>
        <div class='bid-item'><img src='profile_images/<?php echo "{$row['profile_image']}";?>' alt='User'>
            <div class='bid-content'>
                <strong><?php echo "{$row['name']}";?></strong>
                <p style="margin:2px 0 0 0;">Bid Amount : <?php echo "{$row['bid_amount']}";?></p>
           </div> 
          </div>
       
    <?php    }
    }
            ?>
    </div>
    </div>
  </div>

  <!-- Bid Modal -->
  <div class="modal" id="bidModal">
    <div class="modal-content">
      <h3>Place Your Bid</h3>
      <form id="bidForm" action="auction.php" method="post" enctype="multipart/form-data">
        <p>Highest Bid:<span id="modal-highest"><?php echo "\$$highest_bid"; ?></span></p>
        <p>Min Increment: <span id="modal-increment"></span><?php echo "\$$min_increment"; ?></p>
        <input type="number" name="bid_amount" id="userBid" required placeholder="Your bid">
        <input type="hidden" name="user_id" value="<?php echo $user_id;?>">
        <input type="hidden" name="auction_id" value="<?php echo $auction_id;?>">
        <br>
        <button type="submit" name="submit_bid">Submit Bid</button>
        <button type="button" onclick="closeModal()">Cancel</button>
      </form>
    </div>
  </div>
  <script>
    // Modal Functions
    function openModal() {
      document.getElementById('bidModal').style.display = 'flex';
    }

    function closeModal() {
      document.getElementById('bidModal').style.display = 'none';
    }

      </script>
<script>
let lastHighestBid = <?php echo $highest_bid ?? 0; ?>;
const sound = document.getElementById("bidSound");

function fetchBids() {
  const auctionId = "<?php echo $auction_id; ?>";
  const container = document.querySelector(".bid-list");
  const currentBidSpan = document.getElementById("current-bid");

  fetch(`fetch_bids.php?auction_id=${auctionId}`)
    .then(response => response.json())
    .then(data => {
      container.innerHTML = data.bids;

      const newBid = parseFloat(data.highest_bid);
      if (newBid > lastHighestBid) {
        // Update displayed bid
        currentBidSpan.innerText = "$" + newBid;


        lastHighestBid = newBid;
      }
    });
}

// Initial fetch
fetchBids();
setInterval(fetchBids, 1000);
</script>
</body>
</html>
