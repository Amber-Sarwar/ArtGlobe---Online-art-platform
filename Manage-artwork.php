
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ArtGlobe: Manage Requests</title>
    <link rel="stylesheet" href="style.css">
    <style>
        
        table {
            width: 90%;
            margin: 40px auto;
            border-bottom:2px solid grey;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 0 15px rgba(38, 0, 73, 0.2);
            border-radius: 10px;
            overflow: hidden;
            font-size: 100%;
        }

        th, td {
            padding: 10px ;
            text-align: center;
        }

        th {
            background-color: #260049;
            color: #fff;
            font-size: 1.3em;
        }
        td{
            font-size: 1.1em;
        }


        td a{
            text-decoration: none;
            color: #fff;
            background:linear-gradient(136deg,  #260049,rgb(100, 5, 100),rgb(169, 16, 189));;
            padding:5px 20px;
            font-weight:bold;
            border-radius:10px;

        }
        td img{
            height:130px;
            width:150px;
        }
        .heading-bar{
            width: 100%;
            padding: 20px 0;
            text-align: center;
            color: white;
            background-color: #230049;
            font-weight: bold;
            font-size: 2rem;
        }
    </style>
</head>
<body>
    <div class="margin">

        </div>
        <div class="heading-bar">Artworks</div>
    <div class="header">
        <div class="wsname">
            <div class="wslogo"><img class="logo" src="artwork_images/file_0000000057ec61f5b759b6cd862d022c.png" alt="logo globe with brush"></div>
            <div class="name">ArtGlobe</div>
        </div>
        <div class="menu">
            <ul class="nav">
                    <li><a href="admin-dashboard.php" margin="0 10px">Home</a></li>
                    <li><a href="view artists.php" margin="0 10px">Artists</a></li>
                    <li><a href="feedback_view.php" margin="0 10px">Feedback</a></li>
                    <li><a href="manage-request.php">Role Requests</a></li>
                    <li><a href="manage-auctions.php">Auctions</a></li>
                    <li><a href="Manage-artwork.php">Artwork</a></li>
                </ul>
        </div>
        <div class="last-section">
            <div class="login-btn" ><a href="logout.php" >Log out</a></div>
        </div>
    </div>
        <?php
            session_start();
            include("include/connect.php");

            if(isset($_GET['filter'])){
                $query = "SELECT 
                artworks_tbl.*, 
                users_tbl.name AS artist_name, 
                art_type_tbl.art_type AS art_type_name,
                art_medium_tbl.art_medium AS art_medium_name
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
            WHERE DATE(artworks_tbl.created_at) >= CURDATE() AND DATE(artworks_tbl.created_at) < CURDATE() + INTERVAL 1 DAY
                            ";
            }else
            {$query = "SELECT 
                artworks_tbl.*, 
                users_tbl.name AS artist_name, 
                art_type_tbl.art_type AS art_type_name,
                art_medium_tbl.art_medium AS art_medium_name
            FROM 
                artworks_tbl
            JOIN 
                artists_tbl ON artworks_tbl.artist_id = artists_tbl.artist_id
            JOIN 
                users_tbl ON artists_tbl.user_id = users_tbl.user_id
            JOIN 
                art_type_tbl ON artworks_tbl.art_type = art_type_tbl.art_type_id
            JOIN 
                art_medium_tbl ON artworks_tbl.art_medium = art_medium_tbl.art_medium_id;

                            ";}

            $result = mysqli_query($connect, $query);

            if (mysqli_num_rows($result) > 0) {
                echo "<table border='1' cellpadding='0' >
                        <tr>
                            <th>Title</th>
                            <th>Discription</th>
                            <th>Artist</th>
                            <th>Art Type</th>
                            <th>Art Medium</th>
                            <th>Dimensions</th>
                            <th>Status</th>
                            <th>Price</th>
                            <th>Image</th>
                            <th>Action</th>
                        </tr>";

                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>{$row['title']}</td>
                            <td>{$row['description']}</td>
                            <td>{$row['artist_name']}</td>
                            <td>{$row['art_type_name']}</td>
                            <td>{$row['art_medium_name']}</td>
                            <td>{$row['dimensions']}</td>
                            <td>{$row['status']}</td>
                            <td>{$row['price']}</td>
                            <td><img src='artwork_images/{$row['image_url']}'></td>
                            <td><a href='delete.php?id={$row['artwork_id']}'>Delete</a></td>
                        </tr>";
                }

                echo "</table>";

            } else {
                echo "No artwork found.";
            }
        ?>
</body>
</html>
