<?php
require 'includes/db.php';
require 'includes/helpers.php';
require_login();

$amount = $_POST['amount'] * 100;
$ref = uniqid('DRWEB_CHURCH_');

$stmt=$mysqli->prepare("INSERT INTO donations (user_id,amount,reference) VALUES (?,?,?)");
$stmt->bind_param("ids",$_SESSION['user_id'],$_POST['amount'],$ref);
$stmt->execute();

$email=$_SESSION['email'];

$paystack = [
  "email"=>$email,
  "amount"=>$amount,
  "reference"=>$ref,
  "callback_url"=>"http://localhost/drweb_church/paystack_verify.php"
];

$ch = curl_init("https://api.paystack.co/transaction/initialize");
curl_setopt($ch, CURLOPT_HTTPHEADER, [
  "Authorization: Bearer YOUR_PAYSTACK_SECRET_KEY",
  "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POST,true);
curl_setopt($ch, CURLOPT_POSTFIELDS,json_encode($paystack));
curl_setopt($ch, CURLOPT_RETURNTRANSFER,true);

$response=json_decode(curl_exec($ch));
header("Location: ".$response->data->authorization_url);