
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ArtGlobe</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="include/font-awesome.min.css">
    <style>
        
.artist-card {
border: solid 2px #230049;
width: 250px;
height: 350px;
overflow: hidden;
border-radius: 16px;
box-shadow: 0 4px 12px rgba(0,0,0,0.1);
margin: 20px;
transition:transform 0.3s ease ;
}

.artist-card img {
width: 100%;
height: 60%;
object-fit: cover;
object-position: center;
display: block;
transition: transform 0.4s ease;
}

.artist-card:hover{
transform: scale(1.05);
}

.artist-info {
width: 100%;
height: 40%;
background: #230049;
color: #fff;
padding: 20px;
transition: transform 0.3s ease;
text-align: center;
}

/* .artist-card:hover .artist-info {
transform: translateY(10);
} */

.artist-info h3 {
margin: 0;
font-size: 20px;
}

.artist-info p {
margin: 5px 0;
margin-bottom: 15px;
font-size: 14px;
color: #ccc;
}

.artist-info a {
margin-top: 40px;
background:#fff;
color: #230049;
padding: 8px 20px;
text-decoration: none;
border-radius: 6px;
font-size: 14px;
text-align: center;
font-weight: bold;
bottom: 0;
position: relative;
cursor: pointer;
}

.artist-info a:hover {
background: rgb(214, 214, 214);
}
.artist-container{
font-family: sans-serif;
display: flex;
justify-content: center;
flex-wrap: wrap;
padding: 50px;
}
.msg{
    font-weight: bold;
    font-family: Garamond;
    font-size: 1.5rem;
}
.webname{
    font-size: 5rem;
    font-weight: bold;
    color: #230049;
}
.webname-sub{
    font-size: 2rem;
    font-weight: 300;
    color:#230049
}
    </style>
</head>

<body>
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
    <div class="home">

        <div class="hero" style="flex-direction:column;">
            <div class="webname">ArtGlobe</div>
            <div class="webname-sub" style="margin-bottom:3rem;">Discover incredible art and unique auctions</div>
            <div class="search">
                <form action="search.php" method="post" enctype="multipart/form-data" style="width:100%; ">
                   <i class="fa-solid fa-search" style="margin:0 20px;color:rgb(105, 105, 105);font-size:1.5rem;"></i><input class="search-bar" type="text" name="search" placeholder="Search an art or artist" style="padding:2px; font-size:1.2rem">
                </form>
            </div>
        </div>
        <div class="infocontent">
            <div class="text">
                <div class="intro">
                    <h1 class="heading">GET THE ART YOU LOVE</h1><br><br>
                    <h2>Welcome to Our Art Gallery</h2><br><br><h3>Discover a world of creativity, where stunning artworks and exciting auctions come together. Whether you are an art lover,collector or a creator <span class="msg">there is something here just for you</span></h3> 
                    <a href="about.php" class="btn">Learn More</a>
                </div>
                <div class="wrapper-slider">
                    <input type="radio" name="slide" id="one" checked>
                    <input type="radio" name="slide" id="two">
                    <input type="radio" name="slide" id="three">
                    <input type="radio" name="slide" id="four">
                    <input type="radio" name="slide" id="five">

                    <div class="img img-1"><img src="artwork_images/images (11).jpeg" alt=""></div>
                    <div class="img img-2"><img src="artwork_images/jms-kFHz9Xh3PPU-unsplash.jpg" alt=""></div>
                    <div class="img img-3"><img src="artwork_images/FB_IMG_1749201702745.jpg" alt=""></div>
                    <div class="img img-4"><img src="artwork_images/FB_IMG_1749199723965.jpg" alt=""></div>
                    <div class="img img-5"><img src="artwork_images/FB_IMG_1749170286457.jpg" alt=""></div>

                    <div class="sliders">
                    <label for="one"></label>
                    <label for="two"></label>
                    <label for="three"></label>
                    <label for="four"></label>
                    <label for="five"></label>
                    </div>
                    <!-- Arrows -->
                    <div class="arrow left" onclick="changeSlide(-1)"><i class="fa fa-chevron-left "></i></div>
                    <div class="arrow right" onclick="changeSlide(1)"><i class="fa fa-chevron-right "></i></div>

                    <script>
                    const radios = document.querySelectorAll('input[name="slide"]');
                    let currentIndex = 0;

                    function changeSlide(direction) {
                        currentIndex += direction;

                        if (currentIndex < 0) currentIndex = radios.length - 1;
                        if (currentIndex >= radios.length) currentIndex = 0;

                        radios[currentIndex].checked = true;
                    }

                    // Optional: Auto-detect current checked slide on load
                    radios.forEach((radio, i) => {
                        if (radio.checked) currentIndex = i;
                    });
                    </script>


                </div>
               
               
            </div>
            <div class="auction-news">
                <div class="news">
                    <div class="heading">Upcoming Auctions</div>
                    <div class="para">Stay tuned with upcoming evente, newly listed artworks, and winning bids. Don't miss your chance to participate in real-time art auctions from emerging and established artists alike.
                    <br><br><br></div>
                    <div><a href="auctions.php" class="btn">Get Updates</a></div>
                </div>
                <div class="auc-img">
                    <img src="artwork_images/zalfa-imani-1xp5VxvyKL0-unsplash.jpg" alt="">
                
                </div>
                
            </div>
            <div class="heading">Shop By Art Style</div>
            <p class="paragraph">Explore hand-picked collection by category. Whether you are into expressive brushwork or minimalist lines, our curated styles help you to find the art you love</p>
            <div class="categories">
                <div class="category" style="background-image: url(artwork_images/1788bdb1da633a2f9132891fe6bfff29.jpg);">
                    <a href="artwork-display.php?category=acrylic"><h2>Acrylic</h2></a>
                </div>
                <div class="category" style="background-image: url(artwork_images/Iron-the-elements-optimised-abstract-painting-acrylic-roy-awbery-awberyart-reduced.jpg);">
                    <a href="artwork-display.php?category=abstract"><h2>Abstract</h2></a>
                </div>
                <div class="category" style="background-image: url(artwork_images/images\ \(7\).jpeg);">
                    <a href="artwork-display.php?category=sketches"><h2>Sketches</h2></a>
                </div>
                <div class="category" style="background-image: url(artwork_images/FB_IMG_1749180609723.jpg);">
                    <a href="artwork-display.php?category=portrait"><h2>Portraits</h2></a>
                </div>
                <div class="category" style="background-image: url(artwork_images/598FB935-026C-43AE-B15F-A8E292C1C4B5_800x.jpg);">
                    <a href="artwork-display.php?category=sculpture"><h2>Sculptures</h2></a>
                </div>
                <div class="category" style="background-image: url(artwork_images/FB_IMG_1749199761500.jpg);">
                    <a href="artwork-display.php?category=caligraphy"><h2>Caligraphy</h2></a>
                </div>
            </div>    
            <div class="heading">Shop By Price</div>
            <p class="paragraph">Art for every budget. Choose your price range and discover original works that match your taste and wallet</p>
            <div class="prices">
                <a href="artwork-display.php?category=<200"><div>Under 200$ </div></a>
                <a href="artwork-display.php?category=200-500"><div>200$ - 500$ </div></a>
                <a href="artwork-display.php?category=500-1000"><div>500$ - 1000$ </div></a>
                <a href="artwork-display.php?category=1000-2000"><div>1000$ - 2000$ </div></a>
                <a href="artwork-display.php?category=2000-5000"><div>2000$ - 5000$ </div></a>
        
            </div>
        </div>
    
   <div class="heading">Explore Our Best Artists</div>
   <div class="discover-content"><p class="paragraph">Discover artworks from our community of talented artists. Explore their portfolios ,learn their stories and find pieces that resonate you</p></div>
    <div class="artist-container">
        <div class="artist-card">
            <img src="artwork_images/<?PHP include("include/connect.php");
          $query = "SELECT 
              artists_tbl.*, 
              users_tbl.name AS artist_name, 
              users_tbl.email, 
              users_tbl.profile_image
          FROM 
              artists_tbl
          JOIN 
              users_tbl ON artists_tbl.user_id = users_tbl.user_id WHERE artists_tbl.artist_id=101 ;";
              $result=mysqli_query($connect,$query);
              $row=mysqli_fetch_assoc($result);
              echo $row['profile_image'];?>" alt="Artist Artwork">
            <div class="artist-info">
            <h3>Zainab Manzoor</h3>
            <p>Well Known artist for Paintings and Caligraphy</p>

            <a href="artist_profile.php?artist_id=101" >View Profile</a >
            </div>
        </div>
        <div class="artist-card">
            <img src="artwork_images/<?PHP include("include/connect.php");
          $query = "SELECT 
              artists_tbl.*, 
              users_tbl.name AS artist_name, 
              users_tbl.email, 
              users_tbl.profile_image
          FROM 
              artists_tbl
          JOIN 
              users_tbl ON artists_tbl.user_id = users_tbl.user_id WHERE artists_tbl.artist_id=403 ;";
              $result=mysqli_query($connect,$query);
              $row=mysqli_fetch_assoc($result);
              echo $row['profile_image'];?>" alt="Artist Artwork">
            <div class="artist-info">
            <h3>Haleema Sadia</h3>
            <p>Famous for Abstract art</p>
                <a href="artist_profile.php?artist_id=403" >View Profile</a >
            </div>
        </div>
        <div class="artist-card">
            <img src="artwork_images/<?PHP include("include/connect.php");
          $query = "SELECT 
              artists_tbl.*, 
              users_tbl.name AS artist_name, 
              users_tbl.email, 
              users_tbl.profile_image
          FROM 
              artists_tbl
          JOIN 
              users_tbl ON artists_tbl.user_id = users_tbl.user_id WHERE artists_tbl.artist_id=405 ;";
              $result=mysqli_query($connect,$query);
              $row=mysqli_fetch_assoc($result);
              echo $row['profile_image'];?>" alt="Artist Artwork">
            <div class="artist-info">
            <h3>Tayyaba Zahid</h3>
            <p>people know her for her best sculptures</p>
                <a href="artist_profile.php?artist_id=405" >View Profile</a >
            </div>
        </div>
        <div class="artist-card">
            <img src="artwork_images/<?PHP include("include/connect.php");
          $query = "SELECT 
              artists_tbl.*, 
              users_tbl.name AS artist_name, 
              users_tbl.email, 
              users_tbl.profile_image
          FROM 
              artists_tbl
          JOIN 
              users_tbl ON artists_tbl.user_id = users_tbl.user_id WHERE artists_tbl.artist_id=404 ;";
              $result=mysqli_query($connect,$query);
              $row=mysqli_fetch_assoc($result);
              echo $row['profile_image'];?>" alt="Artist Artwork">
            <div class="artist-info">
            <h3>Summiy Ghaffari</h3>
            <p>Famous for nature Paintings</p>
                <a href="artist_profile.php?artist_id=404" >View Profile</a >

            </div>
        </div>
    </div>
    <div class="heading">How our Art Looks in Real Spaces</div>
    <p class="paragraph">See how our atwork transforms living rooms, galleries, studios and more. Browse our inspiration gallery to envision your next peice in your space</p>
    <div class="explores">
        <div>
            <img src="artwork_images/22_3.jpg" alt="">
            <a href=""></a>
        </div>
        <div>
            <img src="artwork_images/FB_IMG_1749198622678.jpg" alt="">
            <a href=""></a>
        </div>
        <div>
            <img src="artwork_images/27f31a59efa5bfb97f3ac75217196dda.jpg" alt="">
            <a href=""></a>
        </div>
        <div>
            <img src="artwork_images/FA98F6EB-6195-4710-9177-6EC18F957F64_800x.png" alt="">
            <a href=""></a>
        </div>
        <div>
            <img src="artwork_images/FB_IMG_1749197648466.jpg" alt="">
            <a href=""></a>
        </div>
        <div>
            <img src="artwork_images/FB_IMG_1749198526088.jpg" alt="">
            <a href=""></a>
        </div>
        <div>
            <img src="artwork_images/Spring1-2021-couch-768x960.jpg" alt="">
            <a href=""></a>
        </div>
        
        <div>
            <img src="artwork_images/FB_IMG_1749201229560.jpg" alt="">
            <a href=""></a>
        </div>
        <div>
            <img src="artwork_images/FB_IMG_1749201397552.jpg" alt="">
            <a href=""></a>
        </div>
        <div>
            <img src="artwork_images/Screenshot_20250606-134255.png" alt="">
            <a href=""></a>
        </div>
    </div>
     <div class="heading">Behind The Scenes</div>
    <p class="paragraph">See how our atwork transforms living rooms, galleries, studios and more. Browse our inspiration gallery to envision your next peice in your space</p>
    <div class="blogs">
        <div>
            <video src="artwork_images/31545f3d3a140a3b793feac313aabbcf.mp4" controls width="300px" height="400px" autoPlay muted></video>
        </div>
        <div>
            <video src="artwork_images/2d961e56654e8fb365e063677a20ea78.mp4" controls width="300px" height="400px"></video>
        </div>
        <div>
            <video src="artwork_images/7fdd4bcc67deaa057389ebf3dc8e2eb6.mp4" controls width="300px" height="400px"></video>
        </div>
        <div>
            <video src="artwork_images/32cea671d159c17fd9fb9ac7a7aed7aa.mp4" controls width="300px" height="400px"></video>
        </div>

        <div>
            <video src="artwork_images/97d2e6e81cfe352ff84d0367929e96e6.mp4" controls width="300px" height="400px"></video>
        </div>
       
        <div>
            <video src="artwork_images/38322b6bf8dd11756ce8018040274867.mp4" controls width="300px" height="400px"></video>
        </div>
        <div>
            <video src="artwork_images/e20f47cddcaa80830360bbc1f9412d25.mp4" controls width="300px" height="400px"></video>
        </div>
        <div>
            <video src="artwork_images/e20829e8e2215935966852cffbca7d50.mp4" controls width="300px" height="400px"></video>
        </div>
        <div>
            <video src="artwork_images/ea40f6eceef3ab2f713c9c8b7cccfe0d.mp4" controls width="300px" height="400px"></video>
        </div>
        <div>
            <video src="artwork_images/Easiest_Painting_with_Toothbrush_😱_🪥_#shorts(360p).mp4" controls width="300px" height="400px"></video>
        </div> 
        <div>
            <video src="artwork_images/efcae0cee7f6925c17d5425bf98b7c87.mp4" controls width="300px" height="400px"></video>
        </div>  
        <div>
            <video src="artwork_images/fde4cfa5610b9cb2a7bd2d5bd72c55e2.mp4" controls width="300px" height="400px"></video>
        </div>
    </div>               
    <div class="about-section">
    <img src="artwork_images/FB_IMG_1749197995174.jpg" alt="Art gallery" height="390vh" width="100%">
    <div class="about-text">
        
      <div width="40vw" class="paragraph">
        <h2 class="statement" style="color:#230049">Art that speaks, artists that shine</h2>
        <p >ArtGlobe is a creative marketplace built for artists and collectors. We bring together art, auctions and digital storytelling giving artists a platform and art lovers a place to explore and connect. <br>Whether you are here to buy, sell or just appreciate, you are part of a vibrant global art community</p>
      </div>
    </div>
  </div></div>
    <?php 
    include("include/footer.php");
    ?>  
</div>
    <script>
  function toggleMenu() {
    const menu = document.getElementById('navMenu');
    menu.classList.toggle('active');
  }
</script>
<script>
//   const radios = document.querySelectorAll('input[name="slide"]');
//   let currentIndex = 0;

//   function changeSlide(direction) {
//     currentIndex += direction;
//     if (currentIndex < 0) currentIndex = radios.length - 1;
//     if (currentIndex >= radios.length) currentIndex = 0;
//     radios[currentIndex].checked = true;
//   }

//   // Set initial index
//   radios.forEach((radio, i) => {
//     if (radio.checked) currentIndex = i;
//   });

//   // Touch swipe detection
//   const slider = document.querySelector('.wrapper-slider');
//   let startX = 0;

//   slider.addEventListener('touchstart', (e) => {
//     startX = e.touches[0].clientX;
//   });

//   slider.addEventListener('touchend', (e) => {
//     let endX = e.changedTouches[0].clientX;
//     let diffX = startX - endX;
//     if (Math.abs(diffX) > 50) {
//       if (diffX > 0) {
//         changeSlide(1); // Swipe left
//       } else {
//         changeSlide(-1); // Swipe right
//       }
//     }
//   });
</script>

</body>
</html>