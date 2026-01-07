<?php
require '../includes/db.php';
require '../includes/helpers.php';
require_admin();

if($_SERVER['REQUEST_METHOD']=='POST'){
 $path="../assets/".basename($_FILES['file']['name']);
 move_uploaded_file($_FILES['file']['tmp_name'],$path);
 $stmt=$mysqli->prepare("INSERT INTO media_gallery (title,file_path) VALUES (?,?)");
 $stmt->bind_param("ss",$_POST['title'],$path);
 $stmt->execute();
}
?>
<!DOCTYPE html>
<html>
<body>
<h2>Upload Media</h2>
<form method="POST" enctype="multipart/form-data">
<input name="title" placeholder="Title"><br>
<input type="file" name="file" required><br>
<button>Upload</button>
</form>
</body>
</html>