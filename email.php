<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__.'/../vendor/autoload.php';

function send_mail($to,$subject,$body){
  $mail=new PHPMailer(true);
  try{
    $mail->isSMTP();
    $mail->Host='smtp.gmail.com';
    $mail->SMTPAuth=true;
    $mail->Username='yourgmail@gmail.com';
    $mail->Password='your_app_password';
    $mail->SMTPSecure='tls';
    $mail->Port=587;

    $mail->setFrom('yourgmail@gmail.com','Church Admin');
    $mail->addAddress($to);
    $mail->isHTML(true);
    $mail->Subject=$subject;
    $mail->Body=$body;
    $mail->send();
  }catch(Exception $e){
    return false;
  }
}