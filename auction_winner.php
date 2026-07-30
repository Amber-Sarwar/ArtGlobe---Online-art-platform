<?php
include("include/connect.php");
session_start();
$email=$_SESSION['email'];
$auction_id = $_POST['auction_id'] ?? '';
$artist_id = $_POST['artist_id'] ?? '';
$higher_bidder_id = $_POST['higher_bidder_id'] ?? '';
$high_bid = $_POST['high_bid'] ?? '';
$title = $_POST['title'] ?? '';
$image = $_POST['image'] ?? '';
$artwork_id = $_POST['artwork_id'] ?? '';

$auction_id = mysqli_real_escape_string($connect, $auction_id);
$artist_id = mysqli_real_escape_string($connect, $artist_id);
$higher_bidder_id = mysqli_real_escape_string($connect, $higher_bidder_id);
$high_bid = mysqli_real_escape_string($connect, $high_bid);
$user_email=mysqli_query($connect,"SELECT user_id FROM users_tbl WHERE email='$email'");
$row=mysqli_fetch_assoc($user_email);
if ($auction_id && $artist_id && $higher_bidder_id) {
        

    if($_SESSION['email']===$row['email']){
        
        $insert = mysqli_query($connect, "INSERT INTO orders_tbl (user_id, artwork_id, total_amount) VALUES ('$higher_bidder_id', '$artwork_id', '$high_bid')");
        $order_id = mysqli_insert_id($connect);
        $_SESSION['order_id'] = $order_id;
        $_SESSION['user_id']=$higher_bidder_id;
        $_SESSION['price'] = $high_bid;
        $_SESSION['artwork_id'] = $artwork_id;
        $_SESSION['auction_id'] = $auction_id;
        $_SESSION['product'] = $title; 
        $payment_form=<<<HTML
            <html>
            <body>
                <form id='confirmOrderForm' action='https://www.sandbox.paypal.com/cgi-bin/webscr?' method='post'>
                     <input type='hidden' name='item_name' value='$title'>
            <input type='hidden' name='amount' value='$high_bid'>
            <input type='hidden' name='business' value='sb-afn0z44223498@business.example.com'>
            <input type='hidden' name='cmd' value='_xclick'>
            <input type='hidden' name='currency_code' value='USD'>
            <input type='hidden' name='return' value='https://localhost/artGallery/auction_payment.php'>
            <input type='hidden' name='cancel_return' value='https://localhost/artGallery/auction_payment.php'>
            
            <img id='modal-image' src='artwork_images/$image' alt='Artwork Image' style="margin-bottom:20px;border:2px solid #230049;border-radius:1rem;">
            <p>Artwork Title: <span id='modal-title' style="margin-left:20px;">$title</span></p>
            <p>Price: <span id='modal-type' style="margin-left:20px;"></span>$high_bid</p>
            <button type='submit' name='confirm' style="background-color:#230049; width:100%;color:white;height:30px;margin: 10px 0;cursor:pointer;">Confirm</button>
            <button type='button' onclick="window.location.href='cancel_auction.php?auction_id'" style="background-color:#230049; width:100%;color:white;height:30px;margin: 10px 0;cursor:pointer;">Cancel</button>
            </form>
            </body>
            </html>
        HTML;
        echo $payment_form;
    }
}  
?>
