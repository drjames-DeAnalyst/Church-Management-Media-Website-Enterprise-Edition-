<?php
require 'includes/db.php';
include 'includes/header.php';
$blogs=$mysqli->query("SELECT * FROM blogs ORDER BY created_at DESC");
?>
<h2 style="padding:20px;">Church Blog</h2>
<?php while($b=$blogs->fetch_assoc()): ?>
<div style="background:#fff;margin:20px;padding:15px;">
<h3><?=$b['title']?></h3>
<p><?=nl2br($b['content'])?></p>
</div>
<?php endwhile; ?>
<?php include 'includes/footer.php'; ?>