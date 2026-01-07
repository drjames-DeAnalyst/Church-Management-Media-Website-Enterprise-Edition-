<?php
require 'includes/db.php';

$ref=$_GET['reference'];

$ch=curl_init("https://api.paystack.co/transaction/verify/".$ref);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
 "Authorization: Bearer YOUR_PAYSTACK_SECRET_KEY"
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER,true);

$response=json_decode(curl_exec($ch));

if($response->data->status=="success"){
  $stmt=$mysqli->prepare("UPDATE donations SET status='success' WHERE reference=?");
  $stmt->bind_param("s",$ref);
  $stmt->execute();
}

header("Location: member_dashboard.php");