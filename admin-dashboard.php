<?php
include "include/connect.php";
$query="SELECT count(*) as total from artists_tbl  ";
$result=mysqli_query($connect,$query);
$row=mysqli_fetch_assoc($result);
$total_artist=$row['total'];

$query="SELECT count(*) as total from feedback_tbl where DATE(created_at) >= CURDATE() AND DATE(created_at) < CURDATE() + INTERVAL 1 DAY";
$result=mysqli_query($connect,$query);
$row=mysqli_fetch_assoc($result);
$today_feedback=$row['total'];

$query="SELECT count(*) as total from role_requests_tbl where status='pending' ";
$result=mysqli_query($connect,$query);
$row=mysqli_fetch_assoc($result);
$pending_requests=$row['total'];

$query="SELECT count(*) as total from users_tbl where role='artist' ";
$result=mysqli_query($connect,$query);
$row=mysqli_fetch_assoc($result);
$approved_requests=$row['total'];

$query="SELECT count(*) as total from auction_request_tbl where status='accepted' ";
$result=mysqli_query($connect,$query);
$row=mysqli_fetch_assoc($result);
$approved_auction_requests=$row['total'];

$query="SELECT count(*) as total from auction_request_tbl where status='rejected' ";
$result=mysqli_query($connect,$query);
$row=mysqli_fetch_assoc($result);
$rejected_auction_requests=$row['total'];

$query="SELECT count(*) as total from auction_request_tbl where status='pending' ";
$result=mysqli_query($connect,$query);
$row=mysqli_fetch_assoc($result);
$pending_auction_requests=$row['total'];

$query="SELECT count(*) as total from artworks_tbl ";
$result=mysqli_query($connect,$query);
$row=mysqli_fetch_assoc($result);
$total_artwork=$row['total'];

$query="SELECT count(*) as total from artworks_tbl where DATE(created_at) >= CURDATE() AND DATE(created_at) < CURDATE() + INTERVAL 1 DAY";
$result=mysqli_query($connect,$query);
$row=mysqli_fetch_assoc($result);
$today_artwork=$row['total'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ArtGlobe: Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body{
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            
        }
        .option{
            width: 250px;
            height: 250px;
            background-color:rgb(153, 153, 153);
            border-radius: 1.5rem;
            color:  #230049;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            font-size:1.5rem;
            padding: 30px;
            text-align: center;
            font-weight: bold;
            cursor: pointer;
        }
        .total{
            margin-top: 10px;
            background-color: #230049;
            color: white;
            padding: 20px;
            border-radius: 1rem;
        }
    </style>
</head>
<body>
    <div class="margin">

        </div>
        <div class="header">
            <div class="wsname">
                <div class="wslogo"><img class="logo" src="artwork_images/file_0000000057ec61f5b759b6cd862d022c.png" alt="logo globe with brush"></div>
                <div class="name">ArtGlobe</div>
            </div>
            <div class="menu">
                <ul class="nav">
                    <li><a href="admin-dashboard.php" margin="0 10px">Home</a></li>
                    <li><a href="view artists.php" margin="0 10px">Artists</a></li>
                    <li><a href="feedback_view.php" margin="0 10px">Feedback</a></li>
                    <li><a href="manage-request.php">Role Requests</a></li>
                    <li><a href="manage-auctions.php">Auctions</a></li>
                    <li><a href="Manage-artwork.php">Artwork</a></li>
                </ul>
            </div>
            <div class="last-section">
                <div class="login-btn" ><a href="logout.php" >Log out</a></div>
            </div>
        </div>

        <div class="option" onclick="window.location.href='view artists.php'">
            <p>Total Artists</p>
            <p class="total" class="total"><?= $total_artist?></p>
        </div>
        <div class="option" onclick="window.location.href='feedback_view.php?filter=today'">
            <p >Today Feedback</p>
            <p class="total"><?= $today_feedback?></p>
        </div>
        <div class="option" onclick="window.location.href='manage-request.php?filter=pending'">
            <p>Pending Artist Role Requests</p>
            <p class="total"><?= $pending_requests?></p>
        </div>
        <div class="option" onclick="window.location.href='manage-auctions.php?filter=pending'">
            <p>Pending Auction Requests</p>
            <p class="total"><?= $pending_auction_requests?></p>
        </div>
        <div class="option" onclick="window.location.href='manage-auctions.php?filter=accepted'">
            <p>Approved Auction Requests</p>
            <p class="total"><?= $approved_auction_requests?></p>
        </div>
        <div class="option" onclick="window.location.href='manage-artwork.php'">
            <p>Total Artworks</p>
            <p class="total"><?= $total_artwork?></p>
        </div>
        <div class="option" onclick="window.location.href='manage-artwork.php?filter=today'">
            <p>New Added Artworks</p>
            <p class="total"><?= $today_artwork?></p>
        </div>
</body>
</html>