<?php
include "smtp\PHPMailerAutoload.php";
require 'smtp\class.phpmailer.php';
function smtp_mailer($to,$subject,$message){
    $mail=new PHPMailer();
    $mail->isSMTP();
    $mail->SMTPAuth = true;
    $mail->SMTPSecure = 'tls';
    $mail->Host = 'smtp.gmail.com';
    $mail->Port = 587;
    $mail->CharSet = 'UTF-8';
    $mail->isHTML(true) ;    
    $mail->Username=('artglobe.artwebsite@gmail.com');
    $mail->Password = 'rllapkcstokxdmof'; 

    $mail->setFrom('artglobe.artwebsite@gmail.com',"ArtGlobe");
    $mail->addAddress($to);
    $mail->Subject = $subject;
    $mail->Body = $message;
    $mail->SMTPOptions= array('ssl'=>array(
        'verify_peer'=>false,
        'verify_peer_name'=>false,
        'allow_self_signed'=>true
    ));
    if(!$mail->Send()){
        echo $mail->ErrorInfo;
    }
    else{
        return 'Sent';
    }

}
?>