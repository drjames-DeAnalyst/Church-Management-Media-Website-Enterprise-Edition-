<?php
require 'includes/db.php';
include 'includes/header.php';
$events=$mysqli->query("SELECT * FROM events ORDER BY event_date");
?>
<h2 style="padding:20px;">Church Events</h2>
<?php while($e=$events->fetch_assoc()): ?>
<div style="background:#fff;margin:20px;padding:15px;">
<h3><?=$e['title']?></h3>
<p><?=$e['description']?></p>
<p><strong>Date:</strong> <?=$e['event_date']?></p>
<p><strong>Location:</strong> <?=$e['location']?></p>
</div>
<?php endwhile; ?>
<?php include 'includes/footer.php'; ?>