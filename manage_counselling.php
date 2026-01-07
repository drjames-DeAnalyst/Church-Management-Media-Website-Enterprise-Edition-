<?php
require '../includes/db.php';
require '../includes/helpers.php';
require_admin();

if(isset($_GET['approve'])){
  $stmt=$mysqli->prepare("UPDATE counselling_requests SET status='approved' WHERE id=?");
  $stmt->bind_param("i",$_GET['approve']);
  $stmt->execute();
}

$data=$mysqli->query("
SELECT c.*,u.email FROM counselling_requests c
JOIN users u ON u.id=c.user_id
ORDER BY c.created_at DESC
");
?>
<!DOCTYPE html>
<html>
<body>
<h2>Counselling Requests</h2>
<?php while($c=$data->fetch_assoc()): ?>
<div style="border:1px solid #aaa;padding:10px;margin:10px;">
<p>Date: <?=$c['preferred_date']?></p>
<p><?=$c['message']?></p>
<p>User: <?=$c['email']?></p>
<p>Status: <?=$c['status']?></p>
<a href="?approve=<?=$c['id']?>">Approve</a>
</div>
<?php endwhile; ?>
</body>
</html>