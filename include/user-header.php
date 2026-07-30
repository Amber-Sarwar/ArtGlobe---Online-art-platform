<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="font awesome/css/all.min.css">
    <style>
      
    .upload-form {
      background-color: white;
      max-width: 500px;
      margin: auto;
      padding: 25px 30px;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .upload-form h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #230049;
      font-weight: boldest;
    }

    .form-group {
      margin-bottom: 15px;
    }

    label {
      display: block;
      font-size:20px;
      margin-bottom: 6px;
      font-weight: 600;
      color: #260049;
    }

    .upload-form input[type="text"],
    .upload-form textarea {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      box-sizing: border-box;
      font-size: 20px;
    }
    
    input[type="submit"] {

      width: 30%;
      background-color:rgb(44, 1, 85);
      color: white;
      padding: 12px;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      font-size: 15px;
      transition: background-color 0.3s ease;
    }
    .btns{
      margin-top:40px;
      display:flex;
      gap:10px;
      justify-content:flex-end;
    }
    .upload-form input[type="submit"]:hover {
      background-color: #230049;
    }
    .upload-form input[type="text"]:focus,
        textarea:focus
        {
            outline:none;
            box-shadow: 0 0 10px #230049;
        }
        .upload-form select option{
            font-size:1.1rem;
        }
        span{
            font-size:1.15rem;
            display:inline-block;
            padding: 10px 20px;
        }
        .image-upload{
            display:block;
            width: 100%;
            border-radius:5px;
            margin: 20px 0;
            display:flex;
            justify-content:center;
            align-items:center;
        }
        .label{
            border-radius:5px 0 0 5px;
            border:2px solid rgb(100, 100, 100);
            font-size:1.1rem;
            border-right-color:#230049;
            padding:15px 20px 12px 19px;
        }
         .image-upload i{
            /* background-color:#230049;
            color:#fff;
            height:100%;
            border-radius:0 5px 5px 0;
            border:2px solid #230049;
            padding:12px 20px;
            cursor:pointer;
            font-size:1.5rem; */
         }.upload-form input[type="radio"]{
            accent-color:#230049;
            padding: 10px 20px;
        }
        .upload-form select{
            display:block;
            width: 100%;
        
            border-radius:5px;
            border:2px solid rgb(100, 100, 100);
            font-size:1.1rem;
            padding: 10px 20px;
        }
    .profile-icon {
      cursor: pointer;
      padding:10px;
    }

    .profile-icon i {
      font-size: 40px;
      color: #260049;
    }
    .profile-icon:hover{
        background-color:rgb(209, 209, 209);
       
        opacity;0.7;
        border-radius:3px;
    }
    /* Dropdown form container */
    .profile-form-dropdown {
      display: none;
      position: fixed;
      top: 88px;
      right: 20px;
      background-color: #fff;
      padding: 20px;
      width: 300px;
      border-radius: 12px;
      box-shadow: 0 4px 15px #260049;
      opacity:0.9;
      z-index: 999;
    }

    .profile-image-container {
      position: relative;
      width: 120px;
      height: 120px;
      margin: 0 auto;
    }

    .profile-image-container img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 50%;
      border: 3px solid #ccc;
    }

    .edit-icon {
      position: absolute;
      bottom: 0;
      right: 0;
      background-color: #260049;
      color: white;
      border: none;
      border-radius: 50%;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      font-size: 10px;
      padding :10px 10px;
    }
    .info{
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .profile-form  p{
        display: block;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 1rem;
        padding:5px 0;
        margin-left: 20px;
    }
    .profile-form label{
        display: block;
        color:#260049;
        font-size:1rem ;
        margin:4px 0px;
        padding: 5pxpx;
        font-family: Arial, Helvetica, sans-serif;
    }
    .profile-form input[type="text"],
    .profile-form input[type="email"],
    .profile-form textarea {
      width: 100%;
      padding: 5px;
      margin-top: 2px;
      border-radius: 6px;
      border: 1px solid #ccc;
      box-sizing: border-box;
      font-size:1rem;
    }
    
    .profile-form textarea {
      resize: vertical;
      height: 80px;
    }

    .profile-form input[type="file"] {
      display: none;
    }
    .editbtn{
      height:30px;
      width: 80px;
      padding: 3px 20px;
      font-weight: 500;
      color: #fff;
      background:linear-gradient(136deg,  #260049,rgb(100, 5, 100),rgb(169, 16, 189));;
      text-align:center;
      border-radius: 10px;
      font-size: 100%;
    }
    .btnedit{
        margin: 5px 60%;
    }
    .artist-section, .buyer-section{
      margin:20px 0 0;
    }
    .artist-section a,.buyer-section a{
      display: block;
      color: #260049;
      font-size:1rem ;
      margin:2px 0px;
      padding: 5px 10px;
      font-family: Arial, Helvetica, sans-serif;
      text-decoration: none;
      cursor: pointer;
      font-weight: bold;
    }
    .artist-section a:hover,.upload:hover{
      border: 1px solid rgb(221, 221, 221);
      background-color: rgb(221, 221, 221);
      border-radius: 2px;
    }

    .modal {
      display: none; /* Hidden by default */
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgba(0,0,0,0.5); /* Background overlay */
    }

    .modal-content {
      background-color: #fff;
      margin: 60px auto;
      padding: 25px 30px;
      border-radius: 12px;
      width: 90%;
      max-width: 500px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
      position: relative;
    }

    .modal-content h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #260049
    }

    .modal .form-group {
      margin-bottom: 15px;
    }

    .modal label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
      color: #230049
    }

    .modalinput[type="text"],
    .modal input[type="number"],
    .modal input[type="datetime-local"] {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 15px;
      box-sizing: border-box;
    }

  
    .modal input[type="submit"] {
  width: 100%;
  background-color: #230049;
  color: white;
  padding: 12px;
  border: none;
  border-radius: 6px;
  font-size: 16px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.modal input[type="submit"]:hover {
  background-color: #150030;
}

    .modal input[type="submit"]:hover {
      background-color: #230049;
    }

    .modal .close-btn {
      position: absolute;
      top: 10px;
      right: 15px;
      background: none;
      border: none;
      font-size: 22px;
      color: #888;
      cursor: pointer;
    }

     .modal .close-btn:hover {
      color: #000;
    }
    
   .upload{
      display: block;
      color: #260049;
      font-size:1rem ;
      margin:2px 0px;
      padding: 5px 10px;
      font-family: Arial, Helvetica, sans-serif;
      text-decoration: none;
      cursor: pointer;
      font-weight: bold;
      border: none;
      background: none;
      width: 100%;
      text-align: left;
   }
   .modal input[type="datetime-local"] {
  background-color: white;
  color: #333;
  font-size: 1rem;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 6px;
  box-sizing: border-box;
}
.modal input[type="text"]:focus,
.modal input[type="number"]:focus,
.modal input[type="datetime-local"]:focus,
.modal input[type="datetime-local"]:hover, {
  box-shadow: 0 0 10px #230049;
   outline: none;
}



/* Style calendar icon */
.modal input[type="datetime-local"]::-webkit-calendar-picker-indicator {
  background: url('font awesome/svgs/solid/calendar-days.svg') no-repeat center;
  background-size: 18px 18px;
  cursor: pointer;
  filter: invert(20%) sepia(100%) saturate(800%) hue-rotate(240deg);
}
.dropdown-artwork{
  position:relative;
  display:none;
}
.artwork-categories{
  display:none;
  position:absolute;
  background-color:white;
  min-width: 160px;
  z-index: 1;
  box-shadow:0 0 4px rgb(218, 218, 218);
}
.artwork-categories li{
  padding:10px;
}
.dropdown-artwork:hover .artwork-categories{
  display: block;
}
/* Upload Modal Overlay */
#uploadModal.modal {
  display: none;
  position: fixed;
  z-index: 1000;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.5);
  overflow: auto;
}

/* Modal Box */
#uploadModal .modal-content {
  background-color: #fff;
  margin: 60px auto;
  padding: 25px 30px;
  border-radius: 12px;
  width: 90%;
  max-width: 500px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
  position: relative;
}

/* Modal Title */
#uploadModal h2 {
  text-align: center;
  margin-bottom: 20px;
  color: #260049;
  font-size: 1.6rem;
}

/* Form Labels and Inputs */
#uploadModal label {
  display: block;
  font-weight: 600;
  margin-bottom: 6px;
  color: #230049;
}
#uploadModal .edit-icon {
       position: relative;
      bottom: 0;
      right: 0;
      color:  #260049;
      background-color: transparent;
      border: none;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      font-size: 1.5rem;
      padding :10px 10px;
}
#uploadModal input[type="text"],
#uploadModal textarea,
#uploadModal select {
  width: 100%;
  padding: 10px 12px;
  margin-bottom: 15px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 1rem;
  box-sizing: border-box;
}

#uploadModal textarea {
  resize: vertical;
  min-height: 80px;
}
#uploadModal input[type="text"]:focus,
#uploadModal textarea:focus{
    box-shadow:0 0 10px #230049;
    outline:none;
}
/* Radio inputs */
#uploadModal input[type="radio"] {
  accent-color: #260049;
  margin-right: 5px;
}

/* File Upload UI */
#uploadModal .image-upload {
  display: flex;
  align-items: center;
  gap: 10px;
  background-color: #f5f5f5;
  padding: 10px;
  border-radius: 6px;
}

.image-upload .label {
  font-weight: 600;
  color: #230049;
}


/* Submit and Cancel Buttons */
#uploadModal input[type="submit"],
#uploadModal button[type="button"] {
  width: 48%;
  padding: 12px;
  font-size: 1rem;
  border-radius: 6px;
  border: none;
  cursor: pointer;
  margin-top: 10px;
}

#uploadModal input[type="submit"] {
  background-color: #260049;
  color: white;
}

#uploadModal input[type="submit"]:hover {
  background-color: #190032;
}

#uploadModal button[type="button"] {
  background-color: #eee;
  color: #333;
}

#uploadModal button[type="button"]:hover {
  background-color: #ddd;
}

/* Close Button */
#uploadModal .close-btn {
  position: absolute;
  top: 10px;
  right: 15px;
  font-size: 24px;
  background: none;
  border: none;
  color: #888;
  cursor: pointer;
}

#uploadModal .close-btn:hover {
  color: #000;
}


@media screen and (max-width: 500px) {
  #uploadModal .modal-content {
    padding: 20px;
  }

  #uploadModal input[type="submit"],
  #uploadModal button[type="button"] {
    width: 100%;
    margin-bottom: 10px;
  }

  .image-upload {
    flex-direction: column;
    align-items: flex-start;
  }
}
.menu-toggle, .mobile-bottom-icons{
  display: none;
}
/* Mobile styles */
@media screen and (max-width: 768px) {
  .menu {
    display: none;
    flex-direction: column;
    position: absolute;
    top: 70px;
    left: 0;
    right: 0;
    background-color: white;
    z-index: 1001;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
  }

  .menu ul {
    flex-direction: column;
    padding: 10px 0;
  }

  .menu ul li {
    text-align: center;
    padding: 12px;
  }

  .menu-toggle {
    display: block;
    position: absolute;
    top: 25px;
    right: 20px;
    font-size: 1.6rem;
    color: #230049;
    z-index: 1002;
    cursor: pointer;
  }

  .mobile-bottom-icons {
    display: flex;
    justify-content: space-around;
    align-items: center;
    position: fixed;
    bottom: 0;
    width: 100%;
    background-color: #fff;
    border-top: 1px solid #ccc;
    padding: 10px 0;
    z-index: 999;
  }

  .mobile-bottom-icons a,
  .mobile-bottom-icons div {
    color: #230049;
    font-size: 1.5rem;
    text-align: center;
    flex: 1;
  }

  .wslogo {
    float: left;
    margin-left: 10px;
  }

  .last-section {
    display: none;
  }

  .nav {
    display: flex;
    flex-direction: column;
    gap: 0;
  }
}

    </style>
</head>
<body>
    <div class="header">
    <div class="wsname">
        <div class="wslogo"><img class="logo" src="artwork_images/file_0000000057ec61f5b759b6cd862d022c.png" alt="logo globe with brush"></div>
        <div class="name">ArtGlobe</div>
    </div>
<!-- Mobile Menu Icon -->
<div class="menu-toggle" onclick="toggleMobileMenu()" >
  <i class="fas fa-bars"></i>
</div>

<!-- Navigation Menu -->
<div class="menu" id="mainMenu">
  <ul class="nav">
    <li><a href="index.php">Discover</a></li>
    <li><a href="artwork-display.php?category=all">Artwork</a></li>
    <li><a href="artists.php">Artist</a></li>
    <li><a href="auctions.php?filter=all">Auctions</a></li>
    <li><a href="about.php">About</a></li>
  </ul>
</div>

<!-- Mobile Bottom Icons -->
<div class="mobile-bottom-icons" >
  <a href="shopping.php"><i class="fas fa-shopping-cart"></i></a>
  <a href="favorite-display.php"><i class="fas fa-heart"></i></a>
  <div onclick="toggleDropdown()"><i class="fas fa-user-circle"></i></div>
</div>
    <div class="last-section">
        <a href="shopping.php"><div class="profile-icon" ><i class="fas fa-shopping-cart" ></i></div></a> 
        <a href="favorite-display.php"><div class="profile-icon" ><i class="fas fa-heart" ></i></div></a> 
        <div class='profile-icon' id="user-icon" onclick="toggleDropdown()"><i class='fas fa-user-circle' ></i></div>
      
        
        
        
    </div>
</div>
<?php
$query="";
$email=$_SESSION['email'];
include("include/connect.php");
if($_SESSION['role']==='buyer')

{
  $query = "SELECT  users_tbl.name, users_tbl.email,users_tbl.shipping_address ,profile_image
            FROM users_tbl 
            WHERE email='$email'";
}
else if($_SESSION['role']==='artist'){
  $query = "SELECT  users_tbl.name, users_tbl.email,users_tbl.shipping_address ,users_tbl.role ,artists_tbl.bio,users_tbl.profile_image
            FROM artists_tbl 
            INNER JOIN users_tbl ON artists_tbl.user_id = users_tbl.user_id
            WHERE users_tbl.email = '$email'";
}
$result = mysqli_query($connect, $query);
$row = mysqli_fetch_assoc($result);
$num=mysqli_num_rows($result);
$image=$row['profile_image'];
  if($_SESSION['role']==='artist'){
    echo "
<div class='profile-form-dropdown' id='profileForm' style='display:none;'>
  <form class='profile-form'>
    <div class='profile-image-container'>
      <img src='profile_images/{$row['profile_image']} ' alt='Profile Image' id='profilePreview'>
    </div class='info'>
    <div>
        <label>Artist Name:</label>
    <p>{$row['name']}</p>

    <label>Email:</label>
    <p>{$row['email']}</p>

    <label>Bio:</label>
    <p>{$row['bio']}</p>
    <label>Shipping Address:</label>
    <p>{$row['shipping_address']}</p>
    <div class='btnedit'><button type='button' onclick='toggleEdit()' class='editbtn'>Edit</button></div>
    <hr>
    <div class='artist-section'>
      <a href='my-artwork.php'>My Artwork</a>
      <button onclick='openUpload()' class='upload' type='button'>Upload Artwork</button>
      <a href='logout.php'>Log out</a>
    </div>
    </div>
    
  </form>
</div>

";
    echo "
<div class='profile-form-dropdown' id='profileFormEdit' style='display:none;'>
  <form class='profile-form' action='update-profile.php' method='post' enctype='multipart/form-data'>
    <div class='profile-image-container'>
      <img src='profile_images/{$row['profile_image']}' alt='Profile Image' id='profilePreviewEdit'>
      <label class='edit-icon' for='profileImageInput'><i class='fas fa-marker' style='color:white;'></i></label>
      <input type='file' id='profileImageInput' name='profile_img' accept='image/*' onchange='previewImageEdit(event)' value='$image'>
    </div>
    <label for='artist_name'>Artist Name :</label>
    <input type='text' name='artist_name' value='{$row['name']}' required />
    <label for='bio'>Bio :</label>
    <textarea name='bio' required>{$row['bio']}</textarea>
    <label for='shipping_address'>Shipping Address:</label>
    <input type='text' name='shipping_address' value='{$row['shipping_address']}' required />
    <div class='btnedit'><button type='submit' class='editbtn'>Save</button></div>
  </form>
</div>

";
  }
  else if($_SESSION['role']==='buyer'){
    echo "
<div class='profile-form-dropdown' id='profileForm' style='display:none;'>
  <form class='profile-form'>
    <div class='profile-image-container'>
      <img src='profile_images/{$row['profile_image']} ' alt='Profile Image' id='profilePreview'>
    </div class='info'>
    <div>
        <label>Name:</label>
    <p>{$row['name']}</p>

    <label>Email:</label>
    <p>{$row['email']}</p>
    <label>Shipping Address:</label>
    <p>{$row['shipping_address']}</p>
    <div class='btnedit'><button type='button' onclick='toggleEdit()' class='editbtn'>Edit</button></div>
    <hr>
    <div class='buyer-section'>
    <a href='logout.php'>Log out</a>
      <a href='role-request.php'>Request for Artist Role</a>
    </div>
    </div>
    
  </form>
</div>

";
echo "
<div class='profile-form-dropdown' id='profileFormEdit' style='display:none;'>
  <form class='profile-form' action='update-profile.php' method='post' enctype='multipart/form-data'>
    <div class='profile-image-container'>
      <img src='profile_images/{$row['profile_image']}' alt='Profile Image' id='profilePreviewEdit'>
      <label class='edit-icon' for='profileImageInput'><i class='fas fa-marker' style='color:white;'></i></label>
      <input type='file' id='profileImageInput' name='profile_img' accept='image/*' onchange='previewImageEdit(event)' value='$image'>
    </div>
    <label for='artist_name'>Artist Name :</label>
    <input type='text' name='artist_name' value='{$row['name']}' required />
    <label for='shipping_address'>Shipping Address:</label>
        <input type='text' name='shipping_address' value='{$row['shipping_address']}' required />

    <div class='btnedit'><button type='submit' class='editbtn'>Save</button></div>
  </form>
</div>

";

}
?>
<!-- Modal -->
  <div id="auctionModal" class="modal" style="display:none;">
    <div class="modal-content">
      <button class="close-btn" onclick="closeModal()">&times;</button>
      <form action="my-artwork.php" method="POST" enctype="multipart/form-data" >
        <h2>Host an Auction</h2>
        <input type="hidden" id="modal_artwork_id" name="artwork_id" value="">
        <div class="form-group">
          <label for="starting_price">Starting Price (PKR)</label>
          <input type="number" id="starting_price" name="starting_price" min="0" step="0.01" required>
        </div>

        <div class="form-group">
          <label for="min_increment">Minimum Increment (PKR)</label>
          <input type="number" id="min_increment" name="min_increment" min="0" step="0.01" required>
        </div>

        <div class="form-group">
          <label for="start_datetime">Start Date & Time</label>
          <input type="datetime-local" id="start_datetime" name="start_datetime" required>
        </div>

        <div class="form-group">
          <label for="end_datetime">End Date & Time</label>
          <input type="datetime-local" id="end_datetime" name="end_datetime" required>
        </div>
        <input type="submit" value="Host Auction" name="host_auction">
      </form>
    </div>
  </div>
  <!-- Upload Artwork Modal -->
<div id="uploadModal" class="modal" style="display:none;">
  <div class="modal-content">
    <button class="close-btn" onclick="closeUpload()">&times;</button>
    <form action="uartwork.php" method="POST" enctype="multipart/form-data">
      <h2>Upload Artwork</h2>

      <div class="form-group">
        <label for="title">Title</label>
        <input type="text" name="title" placeholder="Enter Art Title" required>
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea name="description" placeholder="Enter Art Description" required></textarea>
      </div>

      <div class="form-group">
        <label for="art-type">Art Type</label>
        <select name="art-type" required>
          <option value="painting">Painting</option>
          <option value="abstract">Abstract</option>
          <option value="sculpture">Sculpture</option>
          <option value="caligraphy">Caligraphy</option>
          <option value="drawing">Drawing</option>
        </select>
      </div>

      <div class="form-group">
        <label for="art-medium">Art Medium</label>
        <select name="art-medium" required>
          <option value="oil">Oil</option>
          <option value="acrylic">Acrylic</option>
          <option value="water_color">Water Color</option>
          <option value="wood">Wood</option>
          <option value="metal">Metal</option>
          <option value="stone">Stone</option>
          <option value="clay">Clay</option>
        </select>
      </div>

      <div class="form-group">
        <label for="dimensions">Dimensions</label>
        <input type="text" name="dimensions" placeholder="Enter Art Dimensions" required>
      </div>

      <div class="form-group">
        <label for="price">Price $</label>
        <input type="text" name="price" placeholder="Enter Price" required>
      </div>

      <div class="form-group">
        <label>Orientation</label><br>
        <input type="radio" name="orientation" value="Landscape" required> <span>Landscape</span>
        <input type="radio" name="orientation" value="Portrait" required> <span>Portrait</span>
        <input type="radio" name="orientation" value="square" required> <span>Square</span>
      </div>

      <div class="form-group">
        <div class="image-upload">
        <label for="image_url">Upload Artwork Image</label>
        
          <label class='edit-icon' for='image_url'><i class='fas fa-paperclip' ></i></label>
      <input type='file' id='image_url' name='profile_img' accept='image/*'   style="display:none;">  
        </div>
    </div>

      <input type="submit" value="Upload" name="upload">
      <button type="button" onclick="closeUpload()">Cancel</button>
    </form>
  </div>
</div>
<script>
    function openModal() {
      document.getElementById("auctionModal").style.display = "block";
    }
    function openModal(artworkId) {
    document.getElementById("auctionModal").style.display = "block";
    document.getElementById("modal_artwork_id").value = artworkId;
  }

    function closeModal() {
      document.getElementById("auctionModal").style.display = "none";
    }
  function openUpload() {
    document.getElementById("uploadModal").style.display = "block";
  }

  function closeUpload() {
    document.getElementById("uploadModal").style.display = "none";
  }


  function toggleMobileMenu() {
    const menu = document.getElementById("mainMenu");
    menu.style.display = (menu.style.display === "flex" ? "none" : "flex");
  }



  function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function () {
      const output = document.getElementById('profilePreview');
      if (output) output.src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
  }

  function toggleDropdown() {
    document.getElementById("profileForm").style.display = "block";
    document.getElementById("profileFormEdit").style.display = "none";
  }

  function toggleauction() {
    document.getElementById("auctionform").style.display = "block";
  }
  function toggleEdit() {
    document.getElementById("profileForm").style.display = "none";
    document.getElementById("profileFormEdit").style.display = "block";
  }
  
  function previewImageEdit(event) {
    const reader = new FileReader();
    reader.onload = function(){
      document.getElementById('profilePreviewEdit').src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
  }

  document.addEventListener('click', function(event) {
  const profileForm = document.getElementById('profileForm');
  const profileEditForm = document.getElementById('profileFormEdit');
  const profileIcon = document.getElementById('user-icon');

  const isClickInsideForm = profileForm.contains(event.target) || profileEditForm.contains(event.target);
  const isClickOnIcon = profileIcon.contains(event.target);

  if (!isClickInsideForm && !isClickOnIcon) {
    profileForm.style.display = 'none';
    profileEditForm.style.display = 'none';
  }
})
</script>


</body>
</html>