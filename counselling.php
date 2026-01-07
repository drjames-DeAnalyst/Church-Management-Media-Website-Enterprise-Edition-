<?php
require 'includes/db.php';
require 'includes/helpers.php';
require_login();

if($_SERVER['REQUEST_METHOD']=='POST'){
  $stmt=$mysqli->prepare(
    "INSERT INTO counselling_requests (user_id,preferred_date,message) VALUES (?,?,?)"
  );
  $stmt->bind_param("iss",$_SESSION['user_id'],$_POST['date'],$_POST['message']);
  $stmt->execute();
  $success="Counselling request submitted";
}
include 'includes/header.php';
?>
<h2 style="padding:20px;">Counselling Request</h2>
<?php if(!empty($success)) echo "<p style='color:green;padding:20px;'>$success</p>"; ?>
<form method="POST" style="max-width:600px;margin:20px;">
<label>Preferred Date</label><br>
<input type="date" name="date" required><br><br>
<textarea name="message" placeholder="Describe your need" style="width:100%;padding:8px;"></textarea><br><br>
<button style="padding:10px;background:#0d47a1;color:#fff;">Submit</button>
</form>
<?php include 'includes/footer.php'; ?>