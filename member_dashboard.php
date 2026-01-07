<?php
require 'includes/db.php';
require 'includes/helpers.php';
require_login();
include 'includes/header.php';
?>
<div style="padding:20px;">
<h1 style="color:#0d47a1;">Welcome to Member Dashboard</h1>
<p>Email: <?=$_SESSION['email']?></p>

<div style="display:flex;gap:20px;">
  <div style="background:#fff;padding:20px;border-left:5px solid #0d47a1;">📖 Sermons</div>
  <div style="background:#fff;padding:20px;border-left:5px solid #ffd700;">📅 Events</div>
  <div style="background:#fff;padding:20px;border-left:5px solid #0d47a1;">🙏 Prayer Requests</div>
  <div style="background:#fff;padding:20px;border-left:5px solid #ffd700;">💳 Giving</div>
</div>

<a href="auth/logout.php" style="display:inline-block;margin-top:20px;color:red;">Logout</a>
</div>
<?php include 'includes/footer.php'; ?>