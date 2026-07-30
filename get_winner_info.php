<?php
include("include/connect.php");

$auction_id = $_GET['auction_id'];

$query = "SELECT MAX(bid_amount) as high_bid FROM bids_tbl WHERE auction_id = '$auction_id'";
$result = mysqli_query($connect, $query);
$row = mysqli_fetch_assoc($result);
$high_bid=$row['high_bid'];
$query = "SELECT user_id FROM bids_tbl WHERE bid_amount = '$high_bid'";
$result = mysqli_query($connect, $query);
$row = mysqli_fetch_assoc($result);
echo json_encode([
    'high_bid' => $high_bid ?? 0,
    'user_id' => $row['user_id'] ?? null
]);
?>
