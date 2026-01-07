<?php
require '../includes/db.php';
require '../includes/helpers.php';
require_admin();
$data=$mysqli->query("SELECT * FROM donations WHERE status='success'");
?>
<!DOCTYPE html>
<html>
<body>
<h2>Donations</h2>
<?php while($d=$data->fetch_assoc()): ?>
<p><?=$d['reference']?> — ₦<?=$d['amount']?> — <?=$d['created_at']?></p>
<?php endwhile; ?>
</body>
</html>