<?php
require 'includes/db.php';
include 'includes/header.php';
$data=$mysqli->query("SELECT * FROM media_gallery");
?>
<h2 style="padding:20px;">Media Gallery</h2>
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;padding:20px;">
<?php while($m=$data->fetch_assoc()): ?>
<div>
<img src="<?=$m['file_path']?>" style="width:100%;border-radius:6px;">
<p><?=$m['title']?></p>
</div>
<?php endwhile; ?>
</div>
<?php include 'includes/footer.php'; ?>