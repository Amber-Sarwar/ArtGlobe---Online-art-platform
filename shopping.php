<?php
session_start();
include("include/connect.php");

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}
include"include/user-header.php";
$email = $_SESSION['email'];
$query = "
    SELECT o.order_id, o.total_amount, o.payment_status, o.order_date,
           a.title, a.image_url,
           p.transaction_id, p.amount as paid_amount, p.payment_method
    FROM orders_tbl o
    JOIN users_tbl u ON o.user_id = u.user_id
    JOIN artworks_tbl a ON o.artwork_id = a.artwork_id
    LEFT JOIN payment_tbl p ON o.order_id = p.order_id
    WHERE u.email = '$email'
    ORDER BY o.order_date DESC
";
$result = mysqli_query($connect, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Orders</title>
  <link rel="stylesheet" href="font awesome/css/all.min.css">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f5f5f5;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 1100px;
      margin: 50px auto;
      padding: 0 20px;
    }

    h2 {
      text-align: center;
      background-color: #230049;
      color: white;
      margin-bottom: 30px;
      padding: 20px;
    }

    .order-card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      display: flex;
      padding: 20px;
      margin-bottom: 20px;
      gap: 20px;
      align-items: center;
      border-left: 5px solid #230049;
      flex-wrap: wrap;
    }

    .order-image {
      flex-shrink: 0;
    }

    .order-image img {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 8px;
      border: 2px solid #ddd;
    }

    .order-info {
      flex: 1;
      min-width: 200px;
    }

    .order-info h3 {
      margin: 0 0 10px;
      color: #230049;
    }

    .order-info p {
      margin: 4px 0;
      color: #444;
      font-size: 0.95rem;
    }

    .status {
      padding: 5px 10px;
      background: #230049;
      color: white;
      display: inline-block;
      border-radius: 5px;
      font-size: 0.85rem;
      margin-top: 10px;
      padding:4px 40px;
    }

    .btn-download {
      background: #230049;
      color: white;
      border: none;
      padding: 10px 20px;
      margin-top: 15px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 0.9rem;
      transition: 0.3s ease;
    }

    .btn-download:hover {
      background: #3b146b;
    }

    .no-orders {
      text-align: center;
      font-size: 1.2rem;
      color: #777;
      padding: 50px 20px;
    }

    @media (max-width: 768px) {
      .order-card {
        flex-direction: column;
        align-items: flex-start;
      }

      .order-image img {
        width: 100%;
        height: auto;
      }

      .order-info {
        width: 100%;
      }

      .btn-download {
        width: 100%;
        text-align: center;
      }
    }
  </style>
</head>
<body>
    <div class="margin"></div>
<h2>My Orders</h2>
  <div class="container">
    

    <?php if (mysqli_num_rows($result) > 0): ?>
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="order-card">
          <div class="order-image">
            <img src="artwork_images/<?= $row['image_url'] ?>" alt="Artwork Image">
          </div>
          <div class="order-info">
            <h3><?= htmlspecialchars($row['title']) ?></h3>
            <p><strong>Amount:</strong> $<?= number_format($row['total_amount']) ?></p>
            <p><strong>Order Date:</strong> <?= date("d M Y", strtotime($row['order_date'])) ?></p>
            <p><strong>Payment:</strong> 
              <?= $row['transaction_id'] ? "{$row['payment_method']} (Transaction ID: {$row['transaction_id']})" : "Unpaid" ?>
            </p>
            <span class="status"><?= ucfirst($row['payment_status']) ?></span><br>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="no-orders">You have not placed any orders yet.</div>
    <?php endif; ?>
  </div>
</body>
</html>
