<?php
session_start();
include("include/connect.php");

// Safely assign with fallback values
if(!empty($_GET)){
    $product = $_GET['item-name'] ?? 'N/A';
$price = $_GET['amt'] ?? 'N/A';
$status = $_GET['payment_status'] ?? 'N/A';
$txn_id = $_GET['txn_id'] ?? 'N/A';
$payer_email = $_GET['payer_email'] ?? 'N/A';
$payer_name = ($_GET['first_name'] ?? '') . ' ' . ($_GET['last_name'] ?? '');
$user_id=$_SESSION['user_id'];
$order_id=$_SESSION['order_id'];
if($status==='Completed'){
        $insert = mysqli_query($connect, "
        INSERT INTO payment_tbl (user_id, order_id, payment_method, transaction_id, amount)
        VALUES ('$user_id', '$order_id', 'PayPal', '$txn_id', '$price')
    ");
mysqli_query($connect, "UPDATE orders_tbl SET payment_status='paid' WHERE order_id='$order_id'");
mysqli_query($connect, "UPDATE artworks_tbl SET status='sold' WHERE artwork_id='{$_SESSION['artwork_id']}'");

$insert = mysqli_query($connect, "UPDATE auction_tbl set higher_bidder_id='$higher_bidder_id',
        higher_bid='$high_bid' WHERE  auction_id='$auction_id' AND artist_id='$artist_id';");
        include "send_email.php";
        $winner = mysqli_query($connect,"SELECT email,.name FROM users_tbl WHERE user_id='$higher_bidder_id';");
        $email = mysqli_fetch_assoc($winner);
         $end = mysqli_query($connect,"SELECT end_time FROM auction_request_tbl WHERE auction_id='$auction_id';");
        $end_time = mysqli_fetch_assoc($winner);
        $to=$email['email'];
        $subject="Congratulations! You won the auction for '$title'";
        $message="<h2>Hi {$email['name']},</h2>
            <p>Congratulations! You have won the auction for <strong>'$title'</strong>.</p>
            <p><strong>Winning Bid:</strong> Rs $high_bid</p>
            <p><strong>Auction Ended On:</strong> {$end_time['end_time']}</p>
            <p>Please proceed with payment or contact us if you have any questions.</p>
            <br>
            <p>Thank you for participating!</p>
            <p>– ArtGlobe Team</p>";
        smtp_mailer($to,$subject,$message);
        if ($insert) {
            header("location:".$_SERVER['HTTP_REFERER']);
            echo "<script>alert('Auction Ended')</script>";
            exit;

}
} 
else{
    $result=   mysqli_query($connect, "SELECT end_time FROM  auction_request_tbl WHERE auction_id='{$_SESSION['auction_id']}'");
    $row=mysqli_fetch_assoc($result);
    $endTime=$row['end_time'];
    $date=new DateTime($endTime);
$date->add(new DateInterval('P2D'));
$newDate= $date->format('Y-m-d H:i:s');
   mysqli_query($connect, "UPDATE auction_request_tbl SET end_time='$newDate' WHERE auction_id='{$_SESSION['auction_id']}'");
 
}      
        }
    
?>