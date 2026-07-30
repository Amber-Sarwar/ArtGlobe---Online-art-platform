<?php
    include("include/connect.php");
    $artwork_id=$_POST['artwork_id'];
    $query = "SELECT artworks_tbl.*,art_type_tbl.art_type,art_medium_tbl.art_medium FROM artworks_tbl
    JOIN art_type_tbl ON  artworks_tbl.art_type=art_type_tbl.art_type_id
    JOIN art_medium_tbl ON  artworks_tbl.art_medium=art_medium_tbl.art_medium_id
    WHERE artworks_tbl.artwork_id='$artwork_id';";

    $result = mysqli_query($connect, $query);
    $row = mysqli_fetch_assoc($result);
    
    
    if(isset($_POST['update'])){
      session_start();
      $email=$_SESSION['email'];
      $title=$_POST['title'];
      $description=$_POST['description'];
      $price=$_POST['price'];
      $art_type= $_POST['art-type'];
      $art_medium=$_POST['art-medium'];
      $dimensions=$_POST['dimensions'];
      $orientation = isset($_POST['orientation']) ? $_POST['orientation'] : 'square';
      $ImageFileName = $_FILES["profile_img"]["name"];
      $TempName = $_FILES["profile_img"]['tmp_name'];
      $Path = "artwork_images/".$ImageFileName; 
          move_uploaded_file($TempName,$Path);
          if(($art_type != 'sculpture'))
          {$query = "UPDATE artworks_tbl SET artist_id=SELECT
                  artists_tbl.artist_id,art_type,art_medium,title,description,price,dimensions,orientation,image_url)
                  SELECT
                  art_type_tbl.art_type_id,
                  art_medium_tbl.art_medium_id,
                  '$title',
                  '$description',
                  '$price',
                  '$dimensions',
                  '$orientation',
                  '$ImageFileName'
              FROM 
                  artists_tbl
              JOIN 
                  users_tbl ON users_tbl.user_id = artists_tbl.user_id
              JOIN 
                  art_type_tbl ON art_type_tbl.art_type = '$art_type'
              JOIN 
                  art_medium_tbl ON art_medium_tbl.art_medium = '$art_medium'
              WHERE
                  users_tbl.email='$email'
                              ";
          }
          else{
              $query = "INSERT into artworks_tbl(artist_id,art_type,art_medium,title,description,price,dimensions,image_url)
                  SELECT
                  artists_tbl.artist_id,
                  art_type_tbl.art_type_id,
                  art_medium_tbl.art_medium_id,
                  '$title',
                  '$description',
                  '$price',
                  '$dimensions',
                  '$ImageFileName'
              FROM 
                  artists_tbl
              JOIN 
                  users_tbl ON users_tbl.user_id = artists_tbl.user_id
              JOIN 
                  art_type_tbl ON art_type_tbl.art_type = '$art_type'
              JOIN 
                  art_medium_tbl ON art_medium_tbl.art_medium = '$art_medium'
              WHERE
                  users_tbl.email='$email'
                              ";
          }
          $result = mysqli_query($connect,$query);
              if(mysqli_affected_rows($connect)>0){
                  echo "<script>alert('Inserted Successfully!');
                  </script>";
              }
      }


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update artwork</title>
    <link rel="stylesheet" href="font awesome/css/all.min.css">
    <style>
        #updateModal{
            margin: 50px auto;
            width: 700px;
            font-family: Arial, Helvetica, sans-serif;
        }
        .modal-content{
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 2rem;
            box-shadow: 0 0 10px grey;
            padding: 0 0 50px;
        }
        form{
          flex-grow: 1;
          width: 100%;
        }
        .form-group{
            margin: 25px 25px;
            font-size: 1.2rem;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        h2{
            color: white;
            background-color: #230049;
            padding: 30px;
            text-align: center;
            margin: 0;
            margin-bottom: 20px;
            border-radius: 2rem 2rem 0 0;
        }
        label{
            font-weight: bold;
            margin-right: 20px;
            width: 30%;
            text-align: center;
            font-weight: 600;
      color: #260049;
        }
        input[type='text'],textarea,select{
            padding: 10px;
            border-radius: 10px;
            outline: none;
            font-size: 1.2rem;
            width: 60%;
        }
        input[type='radio']{
            margin-left: 50px;
            accent-color: #260049;
        }
        textarea {
        resize: vertical;
        min-height: 80px;
        }
        input[type="text"]:focus,
        textarea:focus{
            box-shadow:0 0 10px #230049;
            outline:none;
        }
        /* Radio inputs */
        input[type="radio"] {
        
        margin-right: 5px;
        }

        /* File Upload UI */
        .image-upload {
          width: 80%;
        display: flex;
        align-items: center;
        justify-content: space-around;
        gap: 10px;
        background-color: #f5f5f5;
        padding: 10px;
        border-radius: 6px;
        }

        .image-upload .label {
        font-weight: 600;
        color: #230049;
        }
        .edit-icon{
          cursor: pointer;
        }

        /* Submit and Cancel Buttons */
        input[type="submit"],
        button[type="button"] {
        width: 40%;
        padding: 12px;
        font-size: 1rem;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        margin: 10px ;
        }

        input[type="submit"] {
        background-color: #260049;
        color: white;
        }

        input[type="submit"]:hover {
        background-color: #190032;
        }

        button[type="button"] {
        background-color: #eee;
        color: #333;
        }

        button[type="button"]:hover {
        background-color: #ddd;
        }

    </style>
</head>
<body>
    <?php ?>
<div id="updateModal" class="modal">
  <div class="modal-content">
    <form action="update_artwork.php" method="POST" enctype="multipart/form-data">
      <h2>Update Artwork</h2>

      <div class="form-group">
        <label for="title">Title</label>
        <input type="text" name="title" placeholder="Enter Art Title" value="<?php echo $row['title']?>" required>
      </div>

      <div class="form-group">
        <label for="description">Description</label><br><br>
        <textarea name="description" placeholder="Enter Art Description"  required><?php echo $row['description']?></textarea>
      </div>

      <div class="form-group">
        <label for="art-type">Art Type</label>
        <select name="art-type" required>
          <option value="painting" <?php if($row['art_type']=="painting") echo "selected"; ?>>Painting</option>
          <option value="abstract" <?php if($row['art_type']=="abstract") echo "selected"; ?>>Abstract</option>
          <option value="sculpture" <?php if($row['art_type']=="sculpture") echo "selected"; ?>>Sculpture</option>
          <option value="caligraphy" <?php if($row['art_type']=="caligraphy") echo "selected"; ?>>Caligraphy</option>
          <option value="drawing" <?php if($row['art_type']=="drawing") echo "selected"; ?>>Drawing</option>
        </select>
      </div>

      <div class="form-group">
        <label for="art-medium">Art Medium</label>
        <select name="art-medium" required>
          <option value="oil" <?php if($row['art_medium']=="oil") echo "selected"; ?>>Oil</option>
          <option value="acrylic" <?php if($row['art_medium']=="acrylic") echo "selected"; ?>>Acrylic</option>
          <option value="water_color" <?php if($row['art_medium']=="water_color") echo "selected"; ?>>Water Color</option>
          <option value="wood" <?php if($row['art_medium']=="wood") echo "selected"; ?>>Wood</option>
          <option value="metal" <?php if($row['art_medium']=="metal") echo "selected"; ?>>Metal</option>
          <option value="stone" <?php if($row['art_medium']=="stone") echo "selected"; ?>>Stone</option>
          <option value="clay" <?php if($row['art_medium']=="clay") echo "selected"; ?>>Clay</option>
        </select>
      </div>

      <div class="form-group">
        <label for="dimensions">Dimensions</label>
        <input type="text" name="dimensions" placeholder="Enter Art Dimensions" value="<?php echo $row['dimensions']?>" required>
      </div>

      <div class="form-group">
        <label for="price">Price $</label>
        <input type="text" name="price" placeholder="Enter Price"  value="<?php echo $row['price']?>" required>
      </div>

      <div class="form-group">
        <label>Orientation</label><br>
        <input type="radio" name="orientation" value="Landscape" required  <?php if($row['orientation']=="Landscape") echo "checked"; ?>> <span>Landscape</span>
        <input type="radio" name="orientation" value="Portrait" required <?php if($row['orientation']=="Portrait") echo "checked"; ?>> <span>Portrait</span>
        <input type="radio" name="orientation" value="square" required <?php if($row['orientation']=="square") echo "checked"; ?>> <span>Square</span>
      </div>

      <div class="form-group">
        <div class="image-upload">
        <label for="image_url">Upload Artwork Image</label>
        
          <label class='edit-icon' for='image_url'><i class='fas fa-paperclip' ></i></label>
      <input type='file' id='image_url' name='profile_img' accept='image/*'  value="<?php echo $row['image_url']?>"  style="display:none;">  
        </div>
    </div>
        <div class="form-group">
             <input type="submit" value="Update" name="update">
      <button type="button" onclick="window.location.href='artwork_details.php?id=<?php echo $artwork_id;?>'">Cancel</button>
        </div>
     
    </form>
  </div>
</div>
</body>
</html>