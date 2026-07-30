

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
            margin: 7vh auto;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 0 15px rgba(38, 0, 73, 0.2);
            border-radius: 10px;
            overflow: hidden;
            font-size: 100%;
        }

        th, td {
            padding: 15px 20px;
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
        tr:nth-child(even) {
            background-color: #f3f3f3;
        }

        td a{
            text-decoration: none;
            color: #fff;
            background:linear-gradient(136deg,  #260049,rgb(100, 5, 100),rgb(169, 16, 189));;
            padding:15px 25px;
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
        <div class="margin"></div>
        <div class="heading-bar">Artist Information</div>
        <?php
            session_start();
            include("include/connect.php");

            // Admin login check
            // if (!isset($_SESSION['admin_email'])) {
            //     echo "Access denied. Please log in as admin.";
            //     exit;
            // }

            // Query to join request and user based on user_email
            $query = "SELECT  users_tbl.name, users_tbl.email ,artists_tbl.bio,users_tbl.profile_image
                    FROM artists_tbl 
                    INNER JOIN users_tbl ON artists_tbl.user_id = users_tbl.user_id";

            $result = mysqli_query($connect, $query);

            if (mysqli_num_rows($result) > 0) {
                echo "<table border='1' cellpadding='0' >
                        <tr>
                            <th>Artist name</th>
                            <th>Email</th>
                            <th>Bio</th>
                            <th>Image</th>
                            <th >Action</th>
                            
                        </tr>";

                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>{$row['name']}</td>
                            <td>{$row['email']}</td>
                            <td>{$row['bio']}</td>
                            <td><img src='profile_images/{$row['profile_image']}'></td>
                            <td><a href='delete_artist.php?email={$row['email']}'>Delete</a></td>
                        </tr>";
                }

                echo "</table>";

            } else {
                echo "No Artists found.";
         }
?>
</body>
</html>
