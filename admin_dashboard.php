<?php
require '../includes/db.php';
require '../includes/helpers.php';
require_admin();
?>
<!DOCTYPE html>
<html>
<head><title>Admin Dashboard</title></head>
<body style="font-family:Arial;background:#f5f7fa;">
<h2 style="background:#0d47a1;color:#fff;padding:15px;">Admin Dashboard</h2>

<div style="display:flex;gap:15px;padding:20px;">
<a href="manage_sermons.php">📖 Sermons</a>
<a href="manage_events.php">📅 Events</a>
<a href="manage_blogs.php">📰 Blog</a>
<a href="manage_prayers.php">🙏 Prayer Requests</a>
<a href="manage_counselling.php">🧠 Counselling</a>
<a href="manage_donations.php">💰 Donations</a>
<a href="manage_media.php">🖼 Media</a>
</div>
</body>
</html>
