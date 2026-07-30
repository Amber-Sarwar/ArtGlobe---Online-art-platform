<?php
session_start();
$email='';
        if(isset($_SESSION['email']))
        {
            include"include/user-header.php";
            $email=$_SESSION['email'];
        }
        else{
             include"include/header.php";
        }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="font awesome\css\fontawesome.min.css">
    <title>artwork</title>
    <style>
        *{
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }
        img{
           
            height: auto;
            vertical-align: middle;
            display: inline-block;
        }
        .grid-wrapper > div {
            display: flex;
            justify-content: flex-start;
            align-items: center;
            position: relative;
    overflow: hidden;
    border-radius: 6px;
        }
        .grid-wrapper > div > img{
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 5px;
            box-shadow: 3px 3px 6px rgb(119, 119, 119);
        }
        .grid-wrapper:has(> div:only-child) {
  justify-content: flex-start;
}

.grid-wrapper:has(> div:only-child) > div  {
  width: 300px; /* or any fixed size */
  height: auto; /* preserve aspect ratio */
  /* grid-column: auto !important;
  grid-row: auto !important; */
}

        .grid-wrapper{
            display: grid;
            grid-gap: 10px;
            grid-template-columns: repeat(auto-fit,minmax(200px,1fr));
            grid-auto-rows: 200px;
            grid-auto-columns: 300px;
            grid-auto-flow: dense;
            margin: 50px 20px;
        }
        .grid-wrapper > div:hover img {
    filter: blur(2px);
    transform: scale(1.02);
    transition: 0.3s ease;
}

/* Overlay text container */
.overlay-container {
    position: absolute;
    bottom: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    color: #fff;
    padding: 10px;
    font-size: 14px;
    opacity: 0;
    transform: translateY(100%);
    /* transition: 0.3s ease; */
}
.overlay-info{
    color: white;
    font-size: 1.2rem;
    position: absolute;
    bottom: 10px;
    left: 5px;
}
.overlay-info span{
    color:rgb(211, 211, 211);
    font-size: 1rem;
    margin-top: 2px;
}
.grid-wrapper > div:hover .overlay-container {
    opacity: 1;
    transform: translateY(0);
}

/* Top-left icons */.overlay-icons {
    position: absolute;
    top: 10px;
    right: 10px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    opacity: 0;
    transition: 0.3s ease;
}

.grid-wrapper > div:hover .overlay-icons {
    opacity: 1;
}

.overlay-icons button {
    display: flex;
    align-items: center;
    justify-content: center;
    color: #230049;
    border: none;
    padding: 10px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 1.5rem;
    background: white;
    text-align: center;
    transition: all .3s;

}

.overlay-icons button:hover {
    scale:1.05;
}

        .grid-wrapper > div:hover img {
    filter: blur(2px);
    transform: scale(1.02);
    transition: 0.3s ease;
}
        .grid-wrapper .wide{
            grid-column: span 2;
        }
        .grid-wrapper .tall{
            grid-row: span 2;
        }
        .grid-wrapper .big{
            grid-column: span 2;
            grid-row: span 2;
        }
        .grid-wrapper .normal{
            grid-column: span 1;
            grid-row: span 1;
        }
.filter-tabs {
    display: flex;
    gap: 1rem;
    padding: 10px;
    margin: 10px 20px;
    overflow-x: auto;
    overflow-y: hidden;
    white-space: nowrap;
    scroll-behavior: smooth;
    -webkit-overflow-scrolling: touch;
    border-bottom: 2px solid #230049;
    scrollbar-width: none; /* Firefox */
}
.filter-tabs::-webkit-scrollbar {
    display: none; /* Chrome, Safari */
}

.filter-tabs a {
    padding: 10px 20px;
    border: none;
    background: #eee;
    border-radius: 10px;
    cursor: pointer;
    text-decoration: none;
    font-size: 1rem;
    font-weight: 500;
    /* transition: all 0.3s ease; */
    color: #230049;
    white-space: nowrap;
}

.filter-tabs a:hover {
    background-color: #dcdcdc;
}

.filter-tabs a.active,
.filter-tabs a:focus,
.filter-tabs a:visited:focus {
    background: #230049;
    color: white;
    font-weight: bold;
}
.modal{
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    height: 100vh;
    width: 100vw;
    background: rgba(0, 0, 0, 0.5);
    justify-content: center;
    align-items: center;
    z-index: 10000;
}
.modal-content {
    background: #fff;
    padding: 30px;
    border-radius: 1rem;
    max-width: 500px;
    width: 90%;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
}
.modal img{
    width:300px;
    height: 200px;
}
    </style>
</head>
<body>
    <?php
        
include("include/connect.php");
echo "<div class='margin'>

        </div>";
        $category=$_GET?$_GET['category']:$category;
$tabs = array(
    'all' => 'All',
    'painting' => 'Paintings',
    'oil' => 'Oil Paintings',
    'acrylic' => 'Acrylic Paintings',
    'pencil' => 'Pencil Sketches',
    'charcol' => 'Charcol sketches',
    'animals' => 'Animals',
    'drawing' => 'Drawing',
    'water_color' => 'Water Color',
    'abstract' => 'Abstract',
    'portrait' => 'Portrait',
    'nature' => 'Nature',
    'clay' => 'Clay Sculpture',
    'wood' => 'Wood Sculpture',
    'metal' => 'Metal Sculpture',
    'stone' => 'Stone Sculpture',
    'garden' => 'Garden Sculpture',
    'moon' => 'Moon',
    'sunset' => 'Sunset',
);

echo "<div class='filter-tabs' id='filterTabs'>";
foreach ($tabs as $key => $label) {
    $isActive = ($category === $key) ? 'active' : '';
    echo "<a class='$isActive' href='artwork-display.php?category=$key'>$label</a>";
}
echo "</div>";
$query='';  
if($category =='all'){
   
    $query = "SELECT artworks_tbl.*,art_type_tbl.art_type,art_medium_tbl.art_medium FROM artworks_tbl
    JOIN art_type_tbl ON  artworks_tbl.art_type=art_type_tbl.art_type_id
    JOIN art_medium_tbl ON  artworks_tbl.art_medium=art_medium_tbl.art_medium_id;
    ";
}
elseif($category ==='painting'){
    $query = "SELECT * FROM artworks_tbl WHERE art_type=401 ";
}elseif($category ==='garden'){
    $query = "SELECT * FROM artworks_tbl WHERE art_type=402 and (description LIKE '%garden%' or description LIKE '%garden%')";
}
elseif($category ==='sculpture'){
    $query = "SELECT * FROM artworks_tbl WHERE art_type=402 ";
}
elseif($category ==='drawing'){
    $query = "SELECT * FROM artworks_tbl WHERE art_type=403 ";
}
elseif($category ==='abstract'){
    $query = "SELECT * FROM artworks_tbl WHERE art_type=404 ";
}
elseif($category ==='caligraphy'){
    $query = "SELECT * FROM artworks_tbl WHERE art_type=405 ";
}
elseif($category ==='sketches'){
    $query = "SELECT * FROM artworks_tbl WHERE description LIKE '%sketch%' ";
}
elseif($category ==='portrait'){
    $query = "SELECT * FROM artworks_tbl WHERE description LIKE '%portrait%' ";
}
elseif($category ==='nature'){
    $query = "SELECT * FROM artworks_tbl WHERE description LIKE '%nature%' ";
}
elseif($category ==='moon'){
    $query = "SELECT * FROM artworks_tbl WHERE description LIKE '%moon%' ";
}
elseif($category ==='sunset'){
    $query = "SELECT * FROM artworks_tbl WHERE description LIKE '%sunset%' ";
}
elseif($category ==='animals'){
    $query = "SELECT * FROM artworks_tbl WHERE description LIKE '%animal%' ";
}
elseif($category ==='oil'){
    $query = "SELECT * FROM artworks_tbl WHERE art_medium=301 ";
}
elseif($category ==='acrylic'){
    $query = "SELECT * FROM artworks_tbl WHERE art_medium=302 ";
}
elseif($category ==='water_color'){
    $query = "SELECT * FROM artworks_tbl WHERE art_medium=303 ";
}
elseif($category ==='clay'){
    $query = "SELECT * FROM artworks_tbl WHERE art_medium='clay' ";
}
elseif($category ==='metal'){
    $query = "SELECT * FROM artworks_tbl WHERE art_medium=307 ";
}
elseif($category ==='pencil'){
    $query = "SELECT * FROM artworks_tbl WHERE art_medium=309 and description LIKE '%sketch%'";
}
elseif($category ==='charcol'){
    $query = "SELECT * FROM artworks_tbl WHERE art_medium=310 and description LIKE '%sketch%'";
}
elseif($category ==='wood'){
    $query = "SELECT * FROM artworks_tbl WHERE art_medium=304 ";
}
elseif($category ==='stone'){
    $query = "SELECT * FROM artworks_tbl WHERE art_medium=305 ";
}
elseif($category ==='artist'){
    $query = "SELECT * FROM artworks_tbl WHERE artist_id='$artist_id' ";
}
elseif($category ==='<200'){
    $query = "SELECT * FROM artworks_tbl WHERE price<200 ";
}
elseif($category ==='200-500'){
    $query = "SELECT * FROM artworks_tbl WHERE price BETWEEN 200 AND 500 ";
}
elseif($category ==='500-1000'){
    $query = "SELECT * FROM artworks_tbl WHERE price BETWEEN 500 AND 1000 ";
}
elseif($category ==='1000-2000'){
    $query = "SELECT * FROM artworks_tbl WHERE price BETWEEN 1000 AND 2000 ";
}
elseif($category ==='2000-5000'){
    $query = "SELECT * FROM artworks_tbl WHERE price BETWEEN 2000 AND 5000 ";
}
elseif($category ==='cart'){
    $query = "SELECT artworks_tbl.* , orders_tbl.status ,users_tbl.user_id FROM artworks_tbl JOIN orders_tbl ON artworks_tbl,artwork_id=orders_tbl.artwork_id JOIN users_tbl ON orders_tbl,user_id=users_tbl.user_id WHERE users_tbl.email='$email' ";
}
$result = mysqli_query($connect, $query);
if(mysqli_num_rows($result)>0){


    echo "<div class='grid-wrapper'>";
    while($row = mysqli_fetch_assoc($result)){
         $favorit_result=mysqli_query($connect,"SELECT favorites.* FROM favorites  JOIN users_tbl ON favorites.
    user_id=users_tbl.user_id WHERE users_tbl.email='$email' AND favorites.artwork_id={$row['artwork_id']}");


        $title = htmlspecialchars($row['title']);
$price = number_format($row['price']);
$status = ucfirst($row['status']); // e.g., Available, Sold
$image = $row['image_url'];
$artwork_id = $row['artwork_id'];
$orientationClass = '';

if ($row['orientation'] === 'Portrait') $orientationClass = 'tall';
else if ($row['orientation'] === 'Landscape') $orientationClass = 'wide';
else if ($row['orientation'] === 'square') $orientationClass = 'big';
else if ($row['orientation'] === 'normal') $orientationClass = 'normal';

echo "
<div class='$orientationClass' >
    <img src='artwork_images/$image' alt='artwork image'>
    
<div class='overlay-container'>
    <div class='overlay-icons'>
                         
";
if(isset($_SESSION['email'])){
    if($row['status'] != 'sold'&& $row['status'] != 'auction'){
    echo "<button title='Add to Cart' onclick=\"confirmOrder(
  '{$artwork_id}',
  '{$title}',
  '{$row['image_url']}',
  '{$row['art_type']}',
  '{$row['art_medium']}',
  '{$row['dimensions']}',
  {$row['price']}
)\"><i class='fas fa-shopping-cart' ></i></button>
    ";}
        if (mysqli_num_rows($favorit_result) == 1) {
                    echo "
                    <form action='favorite.php' method='POST'>
                        <input type='hidden' name='artwork_id' value='{$row['artwork_id']}'>
                        <button type='submit' name='add-favorit'><i class='fas fa-heart'></i></button>
                    </form>";
                } else {
                    echo "
                    <form action='favorite.php' method='POST'>
                        <input type='hidden' name='artwork_id' value='{$row['artwork_id']}'>
                        <button type='submit' name='add-favorit'><i class='far fa-heart'></i></button>
                    </form>";
                }
}
        
    echo"    <button  onclick=\"window.location.href='artwork-detail.php?id={$row['artwork_id']}'\"><i class='fa fa-info-circle' ></i></button>
</div>
    
    <div class='overlay-info'>
        <strong style='padding:10px'>$title</strong><br>
        <span>Status: $status</span><br>
        <span>Price: $price\$</span>
    </div>
</div>
</div>

";

    }
    echo "</div>
            

    ";
}
include "include/footer.php";

?>
<script>
function confirmOrder(id, title, image, type, medium, dimensions, price) {
  document.getElementById('modal-artwork-id').value = id;
  document.getElementById('paypal-item-name').value = title;
  document.getElementById('modal-price').value = price;
  document.getElementById('modal-type-hidden').value = type;
  document.getElementById('modal-medium-hidden').value = medium;
  document.getElementById('modal-dimensions-hidden').value = dimensions;

  // UI display
  document.getElementById('modal-title').textContent = title;
  document.getElementById('modal-price-display').textContent = price;
  document.getElementById('modal-image').src = 'artwork_images/' + image;
  document.getElementById('modal-type').textContent = type;
  document.getElementById('modal-medium').textContent = medium;
  document.getElementById('modal-dimensions').textContent = dimensions;

  document.getElementById('bidModal').style.display = 'flex';
}

function closeModal() {
  document.getElementById('bidModal').style.display = 'none';
}
</script>


<div class='modal' id='bidModal'>
  <div class='modal-content'>
    <h3 style="color:#230049; margin-bottom:20px;">Confirm Your Order</h3>
    <form id='confirmOrderForm' action='register_order.php' method='post'>
  <input type='hidden' name='artwork_id' id='modal-artwork-id'>
  <input type='hidden' name='item_name' id='paypal-item-name'>
  <input type='hidden' name='price' id='modal-price'>
  <input type='hidden' name='type' id='modal-type-hidden'>
  <input type='hidden' name='medium' id='modal-medium-hidden'>
  <input type='hidden' name='dimensions' id='modal-dimensions-hidden'>


  <img id='modal-image' src='' alt='Artwork Image' style="margin-bottom:20px;border:2px solid #230049;border-radius:1rem;">
  <p>Artwork Title: <span id='modal-title' style="margin-left:20px;"></span></p>
  <p>Art Type: <span id='modal-type' style="margin-left:20px;"></span></p>
  <p>Art Medium: <span id='modal-medium' style="margin-left:20px;"></span></p>
  <p>Dimensions: <span id='modal-dimensions' style="margin-left:20px;"></span></p>
  <p>Price: Rs <span id='modal-price-display' style="margin-left:20px;"></span></p>

  <button type='submit' name='confirm' style="background-color:#230049; width:100%;color:white;height:30px;margin: 10px 0;cursor:pointer;">Confirm</button>
  <button type='button' onclick='closeModal()' style="background-color:#230049; width:100%;color:white;height:30px;margin: 10px 0;cursor:pointer;">Cancel</button>
</form>

  </div>
</div>

</body>
</html>

