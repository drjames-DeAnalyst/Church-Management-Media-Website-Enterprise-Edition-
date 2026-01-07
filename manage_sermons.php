<?php
require '../includes/db.php';
require '../includes/helpers.php';
require_admin();

if($_SERVER['REQUEST_METHOD']=='POST'){
  $stmt=$mysqli->prepare(
    "INSERT INTO sermons (title,description,media_type,media_url) VALUES (?,?,?,?)"
  );
  $stmt->bind_param("ssss",
    $_POST['title'],$_POST['description'],$_POST['media_type'],$_POST['media_url']
  );
  $stmt->execute();
}
$sermons=$mysqli->query("SELECT * FROM sermons ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<body style="font-family:Arial;">
<h2>Add Sermon</h2>
<form method="POST">
<input name="title" placeholder="Title" required><br>
<textarea name="description" placeholder="Description"></textarea><br>
<select name="media_type">
<option value="audio">Audio</option>
<option value="video">Video</option>
<option value="text">Text</option>
</select><br>
<input name="media_url" placeholder="Media URL or text"><br>
<button>Save</button>
</form>

<h3>All Sermons</h3>
<?php while($s=$sermons->fetch_assoc()): ?>
<p><strong><?=$s['title']?></strong> (<?=$s['media_type']?>)</p>
<?php endwhile; ?>
</body>
</html>