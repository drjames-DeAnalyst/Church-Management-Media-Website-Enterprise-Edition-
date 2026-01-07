<?php
require 'includes/db.php';
require 'includes/helpers.php';
require_login();

if($_SERVER['REQUEST_METHOD']=='POST'){
  $stmt=$mysqli->prepare(
    "INSERT INTO prayer_requests (user_id,subject,message) VALUES (?,?,?)"
  );
  $stmt->bind_param("iss",$_SESSION['user_id'],$_POST['subject'],$_POST['message']);
  $stmt->execute();
  $success="Prayer request submitted";
}
include 'includes/header.php';
?>
<h2 style="padding:20px;">Prayer Request</h2>
<?php if(!empty($success)) echo "<p style='color:green;padding:20px;'>$success</p>"; ?>
<form method="POST" style="max-width:600px;margin:20px;">
<input name="subject" placeholder="Subject" required style="width:100%;padding:8px;"><br><br>
<textarea name="message" placeholder="Prayer details" style="width:100%;padding:8px;"></textarea><br><br>
<button style="padding:10px;background:#0d47a1;color:#fff;">Submit</button>
</form>
<?php include 'includes/footer.php'; ?>