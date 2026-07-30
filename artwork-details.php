<?php
session_start();
  include("include/connect.php");
  $artwork_id=$_GET['id'];
  $query = "SELECT 
      artworks_tbl.*, 
      users_tbl.name AS artist_name, 
      users_tbl.profile_image AS artist_image, 
      art_type_tbl.art_type AS art_type_name,
      art_medium_tbl.art_medium AS art_medium_name,
      artists_tbl.city
  FROM 
      artworks_tbl
  JOIN 
      artists_tbl ON artworks_tbl.artist_id = artists_tbl.artist_id
  JOIN 
      users_tbl ON artists_tbl.user_id = users_tbl.user_id
  JOIN 
      art_type_tbl ON artworks_tbl.art_type = art_type_tbl.art_type_id
  JOIN 
      art_medium_tbl ON artworks_tbl.art_medium = art_medium_tbl.art_medium_id
  WHERE 
   artwork_id='$artwork_id';";

  $result = mysqli_query($connect, $query);
  $row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
    <link rel="stylesheet" href="font awesome/css/all.min.css">
  <title>Artwork Details</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f5f5;
      margin: 0;
      padding: 0;
    }
    .container {
      width: 98%;
      display: flex;
      flex-direction: row;
      flex-wrap: wrap;
      max-width: 1200px;
      height: 95vh;
      margin: 10px auto;
      background: white;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    
    @media (min-width: 768px) {
      .left-section, .right-section {
        width: 50%;
      }
    }
    .left-section {
      padding: 20px;
      max-width:45% ;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }
    .left-section .right-section{
      min-width: 100%;
    }
    .left-section .artwork-img {
      max-width: 100%;
      border-radius: 12px;
    }
    .left-section p{
      margin-left: 10px;
    }
    .right-section {
      max-width:40vw ;
      padding: 30px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      overflow-y: auto;
      
    }

    h4 {
      color:  #230049;
      font-size: 1.2rem;
    }
    
    .art-details p {
      font-size: 1rem;
      margin: 5px 0;
      color:rgb(32, 32, 32);
    }
    .art-details strong{
      margin-right: 10px;
    }
    .comments-section {
      margin-top: 5px;
    }
    .comment-box {
      
      margin-bottom: 5px;
    }
    .comment-box textarea {
      width: 90%;
      padding: 5px;
      resize: vertical;
      border: 2px solid #230049;
      border-radius: 6px;
      font-family: Arial, Helvetica, sans-serif;
      font-size: .95rem;
    }
    .comment-box button {
      margin:.1rem 0 .5rem 0;
      padding: 8px 16px;
      background-color: #230049;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    .comment-box button i {
      margin-right: 6px;
    }
    .comments-list {
      max-height: 250px;
      overflow-y: auto;
      border: 1px solid #ddd;
      padding: 10px;
      border-radius: 6px;
      background-color: #fefefe;
    }
    .comment {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      border-bottom: 1px solid #eee;
      padding: 10px 0;
    }
    .comment:last-child {
      border-bottom: none;
    }
    .comment img {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      object-fit: cover;
    }
    .comment strong {
      color: #333;
      display: flex;
      align-items: center;
      padding: 10px 10px 0px;
    }
    .noComment{
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      color:rgb(126, 126, 126);
      gap: 0;
    }
    .comment-content {
      flex: 1;
    }
    .comment-content p{
      margin: 5px;
    }
    .artist_image{
      height:50px;
      width: 50px;
      border-radius:50%;
      object-fit: cover;
    }
    .artist-name{
      width:100%;
      display:flex;
      justify-content:flex-start;
      align-items: center;
      gap:10px;
      color:  #230049;
      margin: 0px 0 5px 200px ;
    }
    .aname{
      display:flex;
      justify-content:flex-start;
      align-items: center;
      gap:10px;
      color:  #230049;
    }
  .art-details{
    background-color:rgb(248, 248, 248);
    padding: 10px;
    padding-left: 30px;
    border-radius: 1rem;
    margin-bottom: 10px;
  }
  .trash{
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
  }
  .trash div{
    width: 50px;
    height:50px;
    border-radius: 50%;
  }
  .trash div:hover{
    background-color: #eee;
  }
  .trash div button{
    height: 100%;
    background: transparent;
    color: #230049;
    font-size: 1.25rem;
  }
  </style>
</head>
<body>
  <div class="container">
    <div class="left-section">
      <?php
        if($row['orientation']==='Portrait'){
          echo "<img src='artwork_images/{$row['image_url']}' alt='Artwork Image' class='artwork-img' height='460px' width='70%'>";
        }
        if($row['orientation']==='Landscape'){
          echo "<img src='artwork_images/{$row['image_url']}' alt='Artwork Image' class='artwork-img' height='400px' width='100%'>";
        }
        if($row['art_type']==="402"||$row['orientation']==='square'){
          echo "<img src='artwork_images/{$row['image_url']}' alt='Artwork Image' class='artwork-img' height='70%' width='80%'>";
        }
      ?>
      <h4 style="padding:0;margin:1rem 0 1rem 0;">Title : <?php echo $row['title'] ; ?></h4>
      <div class='artist-name'><img src="profile_images/<?php echo $row['artist_image'] ; ?>" alt='artwork-img' class="artist_image">
     <div> <h4 class="aname"  style="margin:3px;"><?php echo $row['artist_name'] ; ?></h4>
      <p style="margin:0px;"><strong style="margin:0px;">City:</strong> <?php echo $row['city'] ; ?></p></div>
      
    </div>
      
    </div>
    <div class="right-section">
      <div class="art-details">
        <div class="h4"><h4 style="padding:0;margin:1rem 0 1rem 0;color:#230049;text-align:center;">Details</h4></div>
        <p><strong>Description:</strong> <?php echo $row['description'] ; ?></p>
        <p><strong>Type:</strong><?php echo $row['art_type_name'] ; ?></p>
        <p><strong>Medium:</strong><?php echo $row['art_medium_name'] ; ?></p>
        <p><strong>Price:</strong><?php echo $row['price'] ; ?> $</p>
        <p><strong>Dimensions:</strong><?php echo $row['dimensions'] ; ?> inches</p>
      </div>
        <?php if(isset($_SESSION['email'])){?>
      <div class="comments-section">
        <div class="comment-box">
    <form method="post" action="update_artwork.php">
      <input type="hidden" value="<?php echo $row['artwork_id'] ; ?>" name="artwork_id">
            <div class="button"><button type="submit" name="update_artwork"><i class="fas fa-pencil"></i>Update Artwork</button>
          </form>
        </div>
<?php }?>
        <div class="comments-list">
          <?php
          include("include/connect.php");
          $artwork_id = $row['artwork_id']; // Replace with dynamic value
          $query = "SELECT c.comment_text,c.comment_id, u.name, u.email, u.profile_image FROM comments_tbl c 
                    JOIN users_tbl u ON c.user_id = u.user_id 
                    WHERE c.artwork_id = $artwork_id ORDER BY c.comment_date DESC";
          $result = mysqli_query($connect, $query);
          if(mysqli_affected_rows($connect)>0)
          {while ($row = mysqli_fetch_assoc($result)) {
            $nameOrEmail = $row['name'] ?: $row['email'];
            $profileImg = $row['profile_image'] ;
            $comment = htmlspecialchars($row['comment_text']);
            echo "<div class='comment'>
                    <img src='profile_images/$profileImg' alt='User'>
                    <div class='comment-content'>
                      <strong >$nameOrEmail</strong>
                      <p >$comment</p>
                    </div>";
                    if($_SESSION['role']=='artist'){
                      echo "<div class='trash'>
    <div><button  onclick=\"window.location.href='del-comment.php?id={$row['comment_id']}'\"><i class='fa fa-trash'></i></button></div>
  </div>";
                    }
                  echo "</div>";
          }}
          else{
            echo "<div class='noComment' '><h3 style='margin:12px 5px 2px;'>NO COMMENT!</h3><p style='margin:2px 5px 12px;'>Be the first one to comment</p>";
          }
          ?>
        </div>
      </div>
    </div>
  </div>
  
</body>
</html>
