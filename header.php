<?php require_once 'helpers.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>DR WEB Church</title>
</head>
<body style="margin:0;font-family:Arial;background:#f5f7fa;">

<header style="background:#0d47a1;color:#fff;padding:15px;">
  <strong>⛪ DR WEB Church</strong>
  <span style="float:right;">
    <a href="index.php" style="color:#fff;margin-right:15px;">Home</a>
    <a href="sermons.php" style="color:#fff;margin-right:15px;">Sermons</a>
    <a href="events.php" style="color:#fff;margin-right:15px;">Events</a>
    <a href="blog.php" style="color:#fff;margin-right:15px;">Blog</a>
    <?php if(is_logged_in()): ?>
      <a href="member_dashboard.php" style="color:#ffd700;">Dashboard</a>
    <?php else: ?>
      <a href="auth/login_register.php" style="color:#ffd700;">Login</a>
    <?php endif; ?>
  </span>
</header>