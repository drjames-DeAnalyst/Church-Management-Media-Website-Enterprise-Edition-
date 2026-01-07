<?php
require '../includes/db.php';
require '../includes/helpers.php';
require_admin();

if($_SERVER['REQUEST_METHOD']=='POST'){
  $stmt=$mysqli->prepare(
    "INSERT INTO events (title,event_date,description,location) VALUES (?,?,?,?)"
  );
  $stmt->bind_param("ssss",
    $_POST['title'],$_POST['date'],$_POST['description'],$_POST['location']
  );
  $stmt->execute();
}
$events=$mysqli->query("SELECT * FROM events ORDER BY event_date");
?>
<!DOCTYPE html>
<html>
<body>
<h2>Add Event</h2>
<form method="POST">
<input name="title" placeholder="Event Title" required><br>
<input name="date" type="date" required><br>
<input name="location" placeholder="Location"><br>
<textarea name="description"></textarea><br>
<button>Save Event</button>
</form>

<h3>Upcoming Events</h3>
<?php while($e=$events->fetch_assoc()): ?>
<p><?=$e['title']?> – <?=$e['event_date']?></p>
<?php endwhile; ?>
</body>
</html>