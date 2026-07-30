<?php
session_start();
include("include/connect.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_SESSION['email'])) {
        header("Location: login.php");
        exit();
    }

    $email = $_SESSION['email'];
    $artwork_id = $_POST['artwork_id'];
    $price = $_POST['price'];
    $title = $_POST['item_name'];
    $type = $_POST['type'];
    $medium = $_POST['medium'];
    $dimensions = $_POST['dimensions'];

    // Get user ID
    $user_query = mysqli_query($connect, "SELECT user_id,shipping_address FROM users_tbl WHERE email='$email'");
    $user_data = mysqli_fetch_assoc($user_query);
    $user_id = $user_data['user_id'];
    $shipping_address = $user_data['shipping_address'];

    // Insert order
    $insert = mysqli_query($connect, "INSERT INTO orders_tbl (user_id, artwork_id, total_amount,shipping_address) VALUES ('$user_id', '$artwork_id', '$price','$shipping_address')");

    if ($insert) {

        $order_id = mysqli_insert_id($connect);


        $_SESSION['order_id'] = $order_id;
        $_SESSION['user_id'] = $user_id;
        $_SESSION['price'] = $price;
        $_SESSION['artwork_id'] = $artwork_id;
        $_SESSION['product'] = $title; // artwork title

        $paypal_url = "https://www.sandbox.paypal.com/cgi-bin/webscr?" . http_build_query([
            'cmd' => '_xclick',
            'business' => 'sb-afn0z44223498@business.example.com',
            'item_name' => $title,
            'amount' => $price,
            'currency_code' => 'USD',
            'return' => 'http://localhost/artGallery/add-to-cart.php',
            'cancel_return' => 'http://localhost/artGallery/payment.php',
        ]);

        header("Location: $paypal_url");
        exit();
    } else {
        echo "Error creating order. Please try again.";
    }
} else {
    echo "Invalid request.";
}
?>
