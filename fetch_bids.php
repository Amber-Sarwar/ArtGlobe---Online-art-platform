<?php
include("include/connect.php");
$auction_id = $_GET['auction_id'];

$query = "SELECT bids_tbl.*, users_tbl.name, users_tbl.profile_image 
          FROM bids_tbl 
          JOIN users_tbl ON bids_tbl.user_id = users_tbl.user_id 
          WHERE bids_tbl.auction_id = '$auction_id' 
          ORDER BY bid_amount DESC";

$result = mysqli_query($connect, $query);

$bids_html = "";
$highest_bid = 0;

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        if ($highest_bid == 0) {
            $highest_bid = $row['bid_amount'];
        }

        $bids_html .= "<div class='bid-item'>
                <img src='profile_images/{$row['profile_image']}' alt='User'>
                <div class='bid-content'>
                    <strong>{$row['name']}</strong>
                    <p style='margin:2px 0 0 0;'>Bid Amount: {$row['bid_amount']}</p>
                </div>
              </div>";
    }
} else {
    $bids_html = "<p>No bids yet.</p>";
}

echo json_encode([
    "bids" => $bids_html,
    "highest_bid" => $highest_bid
]);
?>
