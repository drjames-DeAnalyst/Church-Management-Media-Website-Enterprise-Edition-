<?php
require 'includes/db.php';
include 'includes/header.php';
$data=$mysqli->query("SELECT * FROM sermons ORDER BY created_at DESC");
?>
<h2 style="padding:20px;">Sermons</h2>
<?php while($s=$data->fetch_assoc()): ?>
<div style="background:#fff;margin:20px;padding:15px;">
<h3><?=$s['title']?></h3>
<p><?=$s['description']?></p>
<?php if($s['media_type']!='text'): ?>
<audio controls src="<?=$s['media_url']?>"></audio>
<?php else: ?>
<p><?=$s['media_url']?></p>
<?php endif; ?>
</div>
<?php endwhile; ?>
<?php include 'includes/footer.php'; ?>