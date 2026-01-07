<?php
require '../includes/db.php';
require '../includes/helpers.php';
require_admin();

if($_SERVER['REQUEST_METHOD']=='POST'){
  $stmt=$mysqli->prepare("INSERT INTO blogs (title,content) VALUES (?,?)");
  $stmt->bind_param("ss",$_POST['title'],$_POST['content']);
  $stmt->execute();
}
$blogs=$mysqli->query("SELECT * FROM blogs ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<body>
<h2>Create Blog Post</h2>
<form method="POST">
<input name="title" placeholder="Title" required><br>
<textarea name="content" placeholder="Content"></textarea><br>
<button>Publish</button>
</form>

<h3>All Posts</h3>
<?php while($b=$blogs->fetch_assoc()): ?>
<p><strong><?=$b['title']?></strong></p>
<?php endwhile; ?>
</body>
</html>