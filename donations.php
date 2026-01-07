<?php
require 'includes/db.php';
require 'includes/helpers.php';
require_login();
include 'includes/header.php';

$data=$mysqli->query("SELECT * FROM donations WHERE user_id=".$_SESSION['user_id']);
?>
<h2 style="padding:20px;">My Giving History</h2>
<?php while($d=$data->fetch_assoc()): ?>
<p>₦<?=$d['amount']?> — <?=$d['status']?> — <?=$d['created_at']?></p>
<?php endwhile; ?>
<?php include 'includes/footer.php'; ?>