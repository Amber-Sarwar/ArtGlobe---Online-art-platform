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
$payer_name = ($_GET['first_name'] ?? '') .' '. ($_GET['last_name'] ?? '');
$user_id=$_SESSION['user_id'];
$order_id=$_SESSION['order_id'];
    $insert = mysqli_query($connect, "
        INSERT INTO payment_tbl (user_id, order_id, payment_method, transaction_id, amount)
        VALUES ('$user_id', '$order_id', 'PayPal', '$txn_id', '$price')
    ");
mysqli_query($connect, "UPDATE orders_tbl SET payment_status='paid' WHERE order_id='$order_id'");
mysqli_query($connect, "UPDATE artworks_tbl SET status='sold' WHERE artwork_id='{$_SESSION['artwork_id']}'");

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment Confirmation</title>
  <link rel="stylesheet" href="font awesome/css/all.min.css">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f8f8f8;
      margin: 0;
      padding: 0;
    }
    .container{
        display: flex;
        height: 100vh;
        width: 100vw;
        justify-content: center;
        align-items: center;
    }
    .payment-container {
      max-width: 600px;
      width: 450px;
      background: #fff;
      border-radius: 1rem;
      /* padding: 30px; */
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      border: 2px solid #230049;
    }

    .payment-container h2 {
      text-align: center;
      color: #230049;
      margin-bottom: 25px;
    }
    .payment-details{
        margin:30px;
    }
    .payment-details p {
      font-size: 1rem;
      margin: 10px 0;
      padding: 10px;
      background: #f3f3f3;
      border-left: 5px solid #230049;
    }

    .label {
      font-weight: bold;
      color: #230049;
      margin: 5px 20px 5px 10px;
    }
    .wsname{
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    transition: 0.4s;
    width: 100%;

    
}

.name{
    font-family: 'Times New Roman', Times, serif;
    font-weight: bold;
    color: #260049;
    font-size: 4rem;
    text-align: center;
}
.logo{
    height:100px;
    width: 100px;
    filter: drop-shadow(0 0 5px #260049);
}
.close-btn {
      position: relative;
      top: 10px;
      left: 10px;
      background: #230049;
      color: #fff;
      border: none;
      font-size: 18px;
      border-radius: 50%;
      width: 32px;
      height: 32px;
      cursor: pointer;
      /* line-height: 28px; */
      text-align: center;
    }

    .download-btn {
      background-color: #230049;
      position: relative;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 0.5rem;
      font-size: 1rem;
      /* margin: 20px 30px; */
      bottom:10px;
      left:10px;
      right:10px;
      cursor: pointer;
      width: 95%;
    }

    .download-btn:hover {
      background-color: #3e1b6c;
    }
  </style>
</head>
<body>

  <div class="container" >
    <div class="payment-container" id="receipt">
    <button class="close-btn" onclick="window.history.go(-5)">&times;</button>
    <div class="wsname">
        <div class="wslogo"><img class="logo" src="artwork_images/file_0000000057ec61f5b759b6cd862d022c.png" alt="logo globe with brush"></div>
        <div class="name">ArtGlobe</div>
    </div>
    <h2>Payment Confirmation</h2>
    <div class="payment-details">
        <p><span class="label">Artwork Title:</span> <?= htmlspecialchars($product) ?></p>
        <p><span class="label">Amount Paid:</span> $<?= htmlspecialchars($price) ?></p>
        <p><span class="label">Payment Status:</span> <?= htmlspecialchars($status) ?></p>
        <p><span class="label">Transaction ID:</span> <?= htmlspecialchars($txn_id) ?></p>
        <p><span class="label">Payer Name:</span> <?= htmlspecialchars($payer_name) ?></p>
        <p><span class="label">Payer Email:</span> <?= htmlspecialchars($payer_email) ?></p>
    </div>
          <button class="download-btn" onclick="downloadPDF()"><i class="fas fa-file-download" style="margin-right: 18px;"></i>Download as PDF</button>

  </div>
  </div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
function downloadPDF() {
    const element = document.getElementById('receipt');
    html2pdf().from(element).set({
        margin: 10,
        filename: 'payment_receipt.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
    }).save();
}
</script>

</body>
</html>
