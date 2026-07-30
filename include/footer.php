<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="font awesome/css/all.min.css">
    <style>
.footer {
  background-color:rgb(14, 1, 26);
  color: #f2f2f2;
  padding: 40px 20px 20px;
  font-family: 'Segoe UI', sans-serif;
  margin-top: 50px;
}

.footer-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  gap: 20px;
}

.footer-section {
  flex: 1;
  min-width: 250px;
}

.footer-section h3 {
  font-size: 20px;
  margin: 15px 0;
  color:rgb(255, 255, 255);
}

.footer-section ul {
  list-style: none;
  padding: 0;
}
.contact-us{
  display: flex;
  flex-direction: column;
}
.footer-section ul li {
  margin-bottom: 10px;
}
.footer a {
    font-size: large;
    text-decoration: none;
    color: #fff;
    display: inline;
    margin:0 10px;
  }
.footer-section ul li a,
.social-links a {
  color:rgb(230, 227, 227);
  text-decoration: none;
}
.footer-section p a{
  display: inline;
    font: normal;
    text-decoration: underline;
}
.footer-section ul li a:hover,
.social-links a:hover ,.footer-section p a:hover,.contact-us a:hover{
  color: rgb(231, 178, 255);
}

.social-links {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.footer-bottom {
  text-align: center;
  margin-top: 30px;
  border-top: 1px solid #333;
  padding-top: 15px;
  font-size: 14px;
  color: #bbb;
}
.footer .fa-brands ,.footer .fas {
  font-size: 24px;
  color: #fff; /* White or any theme color */
  margin: 0 10px;
  transition: ease 0.3s ease;
}

.footer .fa-brands:hover ,.footer .fas:hover{
  color: rgb(231, 178, 255); /* Change color on hover */
  
}

    </style>
</head>
<body>
<footer class="footer">
  <div class="footer-container">
    <div class="footer-section">
      <h3>Quick Links</h3>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="artwork-display?category=painting">Paintings</a></li>
        <li><a href="artwork-display?id=category=sculpture">Sculpture</a></li>
        <li><a href="artwork-display?id=category=sketches">Sketches</a></li>
        <li><a href="artwork-display?id=caligraphy">Caligraphy</a></li>
        <li><a href="#about">Auctions</a></li>
        <li><a href="#about">Artist</a></li>
        <li><a href="about.php">About</a></li>
      </ul>
    </div>

    <div class="footer-section">
      <h3>Follow Us</h3>
      <div class="social-links">
      <a href="https://instagram.com/yourusername" target="_blank"><i class="fa-brands fa-instagram"></i>Instagram</a>
        <a href="https://tiktok.com/@yourusername" target="_blank"><i class="fa-brands fa-tiktok"></i>TikTok</a>
        <a href="https://pinterest.com/yourusername" target="_blank"><i class="fa-brands fa-pinterest"></i>Pinterest</a>
        <a href="https://facebook.com/yourusername" target="_blank"><i class="fa-brands fa-facebook"></i> Facebook</a>
        <a href="https://facebook.com/yourusername" target="_blank"><i class="fa-brands fa-github"></i> Github</a>
        <a href="https://facebook.com/yourusername" target="_blank"><i class="fa-brands fa-linkedin"></i> Linkedin</a>
      </div>
      <h3>Contact Us</h3>
      <div class="contact-us">
      <a href="https://wa.me/your-number" target="_blank"><i class="fa-brands fa-whatsapp"></i>+92 3409084844</a><br>
      <a href="https://wa.me/your-number" target="_blank"><i class="fas fa-phone"></i>+92 3469701847</a>
      </div>
    </div>

    <div class="footer-section">
      <h3>About ArtGlobe</h3>
      <p style="color:#fff;">ArtGlobe is a creative space showcasing diverse artworks from global artists. Explore, admire, and purchase unique art pieces from emerging talents.</p>
      <div id="feedback" style="margin-top: 20px;">
        <h3>Feedback</h3>
        <form action="feedback.php" method="post" enctype="multipart/form-data">
          <textarea name="feedback" style="width:100%;height:100px;padding:10px;font-size:1rem;resize: vertical;border-radius:10px;" placeholder="Do you have any suggestions for us?" ></textarea>
        <button type="submit" name="submit_feedback" style="background-color:rgb(242, 199, 255);color:#230049;font-weight:bold;padding:10px 20px;border:none;box-shadow:0px 0px 10px  #230049;cursor:pointer;margin:5px 0px 5px 5px;border-radius:3px;">Submit</button>
        </form>
      </div>
    </div>
  </div>

  <div class="footer-bottom">
    <p style="color:#fff;">&copy; 2025 ArtGlobe. All rights reserved. | Designed with ❤️ for art lovers.</p>
  </div>
</footer>

</body>
</html>