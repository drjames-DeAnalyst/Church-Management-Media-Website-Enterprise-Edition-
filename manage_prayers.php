<?php
require '../includes/db.php';
require '../includes/helpers.php';
require_admin();

if(isset($_GET['approve'])){
  $stmt=$mysqli->prepare("UPDATE prayer_requests SET status='approved' WHERE id=?");
  $stmt->bind_param("i",$_GET['approve']);
  $stmt->execute();
}

$requests=$mysqli->query("
SELECT p.*,u.email FROM prayer_requests p
JOIN users u ON u.id=p.user_id
ORDER BY p.created_at DESC
");
?>
<!DOCTYPE html>
<html>
<body style="font-family:Arial;">
<h2>Prayer Requests</h2>
<?php while($r=$requests->fetch_assoc()): ?>
<div style="border:1px solid #ccc;padding:10px;margin:10px;">
<p><strong><?=$r['subject']?></strong></p>
<p><?=$r['message']?></p>
<p>Status: <?=$r['status']?></p>
<p>User: <?=$r['email']?></p>
<a href="?approve=<?=$r['id']?>">Approve</a>
</div>
<?php endwhile; ?>
</body>
</html>