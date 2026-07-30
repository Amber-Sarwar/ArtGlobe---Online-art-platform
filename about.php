<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About Us - Art Gallery</title>
  
    <link rel="stylesheet" href="font awesome/css/all.min.css">
  <style>
    body {
      font-family: Calibri, sans-serif;
      background-color: #f9f9ff;
      color: #2c2c2c;
      margin: 0;
      padding: 0 20px;
    }

    .container {
      margin-top:80px;
      margin-bottom:30px;
      display: flex;
      flex-direction: column;
      flex-wrap: wrap;
      justify-content: center;
      align-items: center;
    }

    .container h1, .container h2 {
      color: #230049;
      display: flex;
      justify-content: center;
      margin-bottom:20px;
    }

    .about-text p {
      line-height: 1.8;
      margin-bottom: 15px;
      display: flex;
      justify-content: center;
      padding: 10px 60px;
      text-align: justify;
      font-size: 20px;
    }

    .container ul {
      padding-left: 20px;
      margin-bottom: 15px;
    }

    .container ul li {
      margin-bottom: 8px;
      list-style-type: square;
      font-size: larger;
      display: flex;
      flex-direction: row;
      padding: 2px 70px;
    }
    .about-section {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      align-items: center;
      margin-bottom: 40px;
    }

    .about-section img {
        width: 50%;
      max-width: 100%;
      border-radius: 10px;
      flex: 1 1 350px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .about-text {
      flex: 2 1 400px;
    }
    .top{
        font-size: 25px;
        margin: 10px 0 50px;
    }
    span{
        font-weight: bold;
        padding: 0 10px;
        color: #230049;
    }
    .about-section i{
        color: #230049;
        padding-right: 20px;
    }
    .whyus-container{
        display: flex;
        justify-content: space-around;
        align-items: center;
        flex-wrap: wrap;
        margin:20px 0 ;
        gap: 50px;
    }
    .whyus-container div:hover{
      scale:.95;
    }
    .whyus-container div{
        display: flex;
        justify-content: center;
        flex-direction: column;
        align-items: center;
        transition:.3s;
    }
    .whyus div{
        border: 4px solid #260049;
        height: 150px;
        width: 150px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .whyus p{
      font-weight: bold;
      font-size: 1.25rem;
      color: #260049;
      margin: 20px 0;
    }
    .whyus i{
        font-size: 50px;
        color: #260049;
    }
    .statement{
      margin:90px 20px 50px;
    }
  </style>
</head>
<?php
        session_start();
        if(isset($_SESSION['email']))
        {
            include"include/user-header.php";
        }
        else{
             include"include/header.php";
        }
   ?>
<body>
<div class="margin">

        </div>
<div class="container">
  <h1 style="font-size: 30px;">About ArtGlobe</h1>
  <p class="top">
    Welcome to <span> ArtGlobe</span> — a global platform where creativity meets opportunity.
  </p>


  <div class="about-section">
    <img src="artwork_images/images (20).jpeg" alt="Art gallery">
    <div class="about-text">
      <h2>Who We Are</h2>
      <div>
        <p>At  ArtGlobe, we’re passionate about supporting artists and giving buyers a place to discover and own unique artworks. We believe that art should be accessible, appreciated, and celebrated. Our website brings together art lovers, collectors, and talented artists from all around the world in a vibrant digital space.</p>
      </div>
    </div>
  </div>

  <div class="about-section">
    <div class="about-text">
      <h2>What We Offer</h2>
      <ul>
      <li><i class="fas fa-book"></i> Online portfolios for artists</li>
      <li><i class="fas fa-shopping-bag"></i>Secure and verified artwork sales</li>
      <li><i class="fas fa-clock"></i>Real-time live bidding system</li>
      <li><i class="fas fa-box-open"></i>Reliable order tracking and delivery</li>
    </ul>
    </div>
    <img src="artwork_images/Screenshot_20250606-124942.png" alt="Artwork being sold">
  </div>

  <div class="about-section">
    <img src="artwork_images/zalfa-imani-1xp5VxvyKL0-unsplash.jpg" alt="Live auction event">
    <div class="about-text">
      <h2>Live Auctions</h2>
      <p>Watch bids update in real time and compete for your favorite artwork — all from your browser or phone. Our Pusher-powered live bidding system ensures fairness and instant updates.</p>
    </div>
  </div>

  <h2 style=" margin:90px 0 10px;">Why Choose Us?</h2>
  <div class="whyus-container">
    <div class="whyus"><div><i class="fas fa-circle-check"></i></div><p>Easy-to-use platform</p></div>
    <div class="whyus"><div ><i class="fas fa-globe"></i></div><p>Global artist exposure</p></div>
    <div class="whyus"><div ><i class="fas fa-user-lock"></i></div><p>Secure user accounts</p></div>
    <div class="whyus"><div ><i class="fas fa-mobile-alt"></i></div><p>Mobile-friendly design</p></div>
  </div>
  <h2 class="statement">Art that speaks, artists that shine</h2>


</div>
<?php include "include/footer.php" ;?>
</body>
</html>
