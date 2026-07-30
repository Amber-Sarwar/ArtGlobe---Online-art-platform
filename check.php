<?php
$endTime='2025-07-06 01:28:00';
$date=new DateTime($endTime);
$date->add(new DateInterval('P2D'));
$newDate= $date->format('Y-m-d H:i:s');
    echo $newDate;
?>