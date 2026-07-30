<?php
session_start();
if(isset($_GET))
{$email = $_GET['email'];
include("include/connect.php");

// Sanitize input to prevent SQL injection
$email = mysqli_real_escape_string($connect, $email);
// Delete the request from role_requests_tbl
$result=mysqli_query($connect, "select *from users_tbl WHERE email='$email'");
if (mysqli_num_rows($result) === 1) {
    $row = mysqli_fetch_assoc($result);
    $id=$row['user_id'];
    mysqli_query($connect, "DELETE FROM artists_tbl WHERE user_id='$id'");
}
$query="UPDATE users_tbl SET role='buyer' WHERE email='$email'";

mysqli_query($connect, $query);
header("location:view artists.php");}
?>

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
                    <li><a href="view artists.php" margin="0 10px">View Artists</a></li>
                    <li><a href="manage-request.php">Manage Requests</a></li>
                    <li><a href="manage-auctions.php">Manage Auctions</a></li>
                    <li><a href="Manage-artwork.php">Manage Artwork</a></li>
                </ul>
            </div>
            <div class="last-section">
                <div class="login-btn" ><a href="logout.php" >Log out</a></div>
            </div>
        </div>
        <div class="margin"></div>
        <div class="heading-bar">Feedback</div>
        <?php
            session_start();
            include("include/connect.php");

            $query = "SELECT  * FROM feedback_tbl ";

            $result = mysqli_query($connect, $query);

            if (mysqli_num_rows($result) > 0) {
                echo "<table border='1' cellpadding='0' >
                        <tr>
                            <th>#</th>
                            <th>User_email</th>
                            <th>Feedback</th>
                            
                        </tr>";

                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>{$row['feedback_id']}</td>
                            <td>{$row['user_email']}</td>
                            <td>{$row['feedback']}</td>
                        </tr>";
                }

                echo "</table>";

            } else {
                echo "No Feedback found.";
         }
?>
</body>
</html>
