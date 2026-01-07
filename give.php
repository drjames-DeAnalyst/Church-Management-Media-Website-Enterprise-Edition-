<?php
require 'includes/db.php';
require 'includes/helpers.php';
require_login();
include 'includes/header.php';
?>
<h2 style="padding:20px;">Online Giving</h2>

<form method="POST" action="paystack_init.php" style="max-width:400px;margin:20px;">
<label>Amount (₦)</label><br>
<input type="number" name="amount" required style="width:100%;padding:8px;"><br><br>
<button style="padding:10px;background:#d4af37;color:#000;">Give Now</button>
</form>

<?php include 'includes/footer.php'; ?>