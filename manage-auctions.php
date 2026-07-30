<?php
session_start();
include("include/connect.php");
include "send_email.php";
if(isset($_POST['submit'])){
$email=$_POST['email'];
$auction_id=$_POST['auction_id'];
$artwork_id=$_POST['artwork_id'];
$action=$_POST['action'];
 $fetch = "SELECT artworks_tbl.* ,auction_request_tbl.* from artworks_tbl join auction_request_tbl on artworks_tbl.artwork_id=auction_request_tbl.artwork_id where auction_request_tbl.auction_id='$auction_id';";
        $result=mysqli_query($connect, $fetch);
        $row=mysqli_fetch_assoc($result);
        $title=$row['title'];
        $artist_email=$row['email'];
        
        $start_time=$row['start_time'];
        $starting_price=$row['starting_bid'];
        $minimum_increment=$row['minimum_increment'];
         $insert = "SELECT artist_id ,users_tbl.name from artists_tbl join users_tbl on artists_tbl.user_id=users_tbl.user_id where users_tbl.email='$email';";
        $result=mysqli_query($connect, $insert);
        $row=mysqli_fetch_assoc($result);
        $artist=$row['name'];
            if($action==='accept')
            // Update request status to accepted
            {
                
        
        $user_id=$row['artist_id'];
                $insert = "INSERT INTO auction_tbl (auction_id,artist_id)
                   VALUES ('$auction_id','$user_id');";
        mysqli_query($connect, $insert);
                $update = "UPDATE auction_request_tbl SET status = 'accepted' WHERE auction_id = '$auction_id'";
            mysqli_query($connect, $update);
$status_artwork = "UPDATE artworks_tbl SET status = 'auction' WHERE artwork_id = '$artwork_id'";
            mysqli_query($connect, $status_artwork);
           
            echo "<script>alert('Auction request accepted and auction created successfully!');</script>";
            $subject="Upcoming Auction Alert!";
                
                $result=mysqli_query($connect,"SELECT * FROM users_tbl");
                while($row=mysqli_fetch_assoc($result)){
                    $message="<p>Hi <strong>{$row['name']}</strong>,</p>
                <p>We’re excited to let you know that a new auction will begin soon on <strong>ArtGlobe</strong>!</p>
                <table style=margin: 20px 0;>
                <tr>
                    <td><strong>Artwork:</strong></td>
                    <td>{$title}</td>
                </tr>
                <tr>
                    <td><strong>Artist:</strong></td>
                    <td>{$artist}</td>
                </tr>
                <tr>
                    <td><strong>Start Time:</strong></td>
                    <td>{$start_time}</td>
                </tr>
                <tr>
                    <td><strong>Starting Bid:</strong></td>
                    <td>{$starting_price}</td>
                </tr>
                <tr>
                    <td><strong>Minimum Increment:</strong></td>
                    <td>{$minimum_increment}</td>
                </tr>
                </table>
                <p>
                Get ready to place your bid and own a unique piece of art. Click the link below to view the auction details:
                </p>
                <p>
                <a href='localhost/artGallery/auctions.php?$filter=upcoming' style='background-color: #230049;color:white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>View Auction</a>
                </p>

                <p>
                Good luck and happy bidding!<br>
                – The ArtGlobe Team
                </p>
                ";
            
                    smtp_mailer($row['email'],$subject,$message);
                }
        }
            if($action==='reject')
            // Update request status to accepted
            {
                $update = "UPDATE auction_request_tbl SET status = 'rejected' WHERE auction_id = '$auction_id'";
            mysqli_query($connect, $update);}
    if($action==='cancel'){
        $update = "UPDATE auction_request_tbl SET status = 'rejected' WHERE auction_id = '$auction_id'";
            mysqli_query($connect, $update);
            mysqli_query($connect, "DELETE FROM auction_tbl WHERE auction_id='$auction_id'");
            $subject="Auction Request Update";
            $message="<p>Hi {$artist},</p>

            <p>Thank you for submitting your artwork titled <strong>{$title}</strong> for auction on <strong>ArtGlobe</strong>.</p>

            <p>After reviewing your request, we regret to inform you that it was not approved for listing at this time.</p>

            <p>This could be due to one or more of the following reasons:</p>
            <ul>
            <li>The artwork does not meet our quality or originality criteria</li>
            <li>Incomplete or inaccurate details in the submission</li>
            <li>Our current auction schedule is full</li>
            </ul>
            <p>If you believe this was a mistake or have questions, you can reach out to our support team at <a href='artglobe.artwebsite@gmail.com'>support@yourwebsite.com</a>.</p>

            <p>Thank you for being a valued part of our artist community.</p>

            <p>Best regards,<br>
            The ArtGlobe Team</p>
";
smtp_mailer($artist_email,$subject,$message);

    }
}
if(isset($_GET['accepted'])){
    $query = "SELECT ar.auction_id,ar.artwork_id, ar.status, ar.created_at,
       ar.start_time, ar.end_time, ar.starting_bid, ar.minimum_increment,
       u.name AS user_name, u.email, u.profile_image,
       a.title, a.image_url AS artwork_image,
       ar.artwork_id
FROM auction_request_tbl ar
INNER JOIN users_tbl u ON ar.email = u.email
INNER JOIN artworks_tbl a ON ar.artwork_id = a.artwork_id 
WHERE ar.status='accepted";
}
else if(isset($_GET['pending'])){
    $query = "SELECT ar.auction_id,ar.artwork_id, ar.status, ar.created_at,
       ar.start_time, ar.end_time, ar.starting_bid, ar.minimum_increment,
       u.name AS user_name, u.email, u.profile_image,
       a.title, a.image_url AS artwork_image,
       ar.artwork_id
FROM auction_request_tbl ar
INNER JOIN users_tbl u ON ar.email = u.email
INNER JOIN artworks_tbl a ON ar.artwork_id = a.artwork_id 
WHERE ar.status='pending";
}
else 
{$query = "SELECT ar.auction_id,ar.artwork_id, ar.status, ar.created_at,
       ar.start_time, ar.end_time, ar.starting_bid, ar.minimum_increment,
       u.name AS user_name, u.email, u.profile_image,
       a.title, a.image_url AS artwork_image,
       ar.artwork_id
FROM auction_request_tbl ar
INNER JOIN users_tbl u ON ar.email = u.email
INNER JOIN artworks_tbl a ON ar.artwork_id = a.artwork_id
ORDER BY ar.created_at DESC;
";}

$result = mysqli_query($connect, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ArtGlobe: Auction Requests</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }

        h2 {
            text-align: center;
            color: #230049;
            margin-top: 30px;
        }

        table {
            width: 90%;
            margin: 30px auto;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 0 15px rgba(38, 0, 73, 0.2);
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 15px 20px;
            text-align: center;
            font-size: 1.1em;
        }

        th {
            background-color: #260049;
            color: #fff;
            font-size: 1.1em;
            font-weight:normal;
        }

        img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 5px;
        }

        .profile {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            vertical-align: middle;
            margin-bottom: 5px;
        }

        .action-btn {
            text-decoration: none;
            color: #fff;
            background: linear-gradient(136deg, #260049, rgb(100, 5, 100), rgb(169, 16, 189));
            padding: 6px 18px;
            font-weight: bold;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            font-size: 1em;
        }

        .form {
            display: inline-block;
            margin: 2px;
        }

        .user-info h5 {
            margin: 5px 0 2px;
            font-size: 1em;
        }

        .user-info small {
            color: #555;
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
        <div class="heading-bar">Auctions Requests</div>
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
    <table>
        <tr>
            <th>#</th>
            <th>User</th>
            <th>Artwork</th>
            <th>Starting Bid</th>
            <th>Start Time</th>
            <th>End Time</th>
            <th>Status</th>
            <th colspan="2">Actions</th>
        </tr>

        <?php
        $count = 1;
        if(mysqli_num_rows($result)>0)
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>{$count}</td>";
            echo "<td>
                    <img src='profile_images/{$row['profile_image']}' class='profile'><br>
                    <div class='user-info'>
                        <h5>{$row['user_name']}</h5>
                        <small>{$row['email']}</small>
                    </div>
                  </td>";
            echo "<td>
                    <img src='artwork_images/{$row['artwork_image']}' alt='Artwork'><br>
                    <strong>{$row['title']}</strong>
                  </td>";
            echo "<td>PKR {$row['starting_bid']}<br>+{$row['minimum_increment']}</td>";
            echo "<td>{$row['start_time']}</td>";
            echo "<td>{$row['end_time']}</td>";
            echo "<td><strong>{$row['status']}</strong></td>";

            if ($row['status'] === 'pending') {
                echo "<td><form method='post' action='manage-auctions.php' class='form' enctype='multipart/form-data'>
                        <input type='hidden' name='auction_id' value='{$row['auction_id']}'>
                        <input type='hidden' name='artwork_id' value='{$row['artwork_id']}'>
                        <input type='hidden' name='email' value='{$row['email']}'>
                        <input type='hidden' name='action' value='accept'>
                        <button type='submit' class='action-btn'name='submit' value='submit'>Accept</button>
                      </form> </td>";
                echo "<td><form method='post' action='manage-auctions.php' class='form' enctype='multipart/form-data'>
                        <input type='hidden' name='auction_id' value='{$row['auction_id']}'>
                        <input type='hidden' name='artwork_id' value='{$row['artwork_id']}'>
                        <input type='hidden' name='email' value='{$row['email']}'>
                        <input type='hidden' name='action' value='reject'>
                        <button type='submit' class='action-btn' name='submit'>Reject</button>
                      </form></td>";
            }else if ($row['status'] === 'accepted'){
                echo "<td><form method='post' action='manage-auctions.php' class='form' enctype='multipart/form-data'>
                        <input type='hidden' name='auction_id' value='{$row['auction_id']}'>
                        <input type='hidden' name='artwork_id' value='{$row['artwork_id']}'>
                        <input type='hidden' name='email' value='{$row['email']}'>
                        <input type='hidden' name='action' value='cancel'>
                        <button type='submit' class='action-btn' name='submit'>Cancel</button>
                      </form></td>";
            }

            echo "</tr>";
            $count++;
        }
        ?>
    </table>

</body>
</html>
