<?php
require '../includes/db.php';

if($_SERVER['REQUEST_METHOD']=='POST'){
  $email = trim($_POST['email']);
  $password = $_POST['password'];
  $fullname = $_POST['fullname'] ?? null;

  if(!filter_var($email,FILTER_VALIDATE_EMAIL) || !str_ends_with($email,'@gmail.com')){
    $error="Gmail only allowed";
  }
  elseif(strlen($password)<8){
    $error="Password too short";
  }
  else{
    if(isset($_POST['register'])){
      $hash = password_hash($password,PASSWORD_DEFAULT);
      $stmt=$mysqli->prepare("INSERT INTO users (fullname,email,password_hash) VALUES (?,?,?)");
      $stmt->bind_param("sss",$fullname,$email,$hash);
      if($stmt->execute()){
        $success="Registration successful. Login now.";
      }else{
        $error="Email already exists";
      }
    }
    if(isset($_POST['login'])){
      $stmt=$mysqli->prepare("SELECT id,password_hash,role FROM users WHERE email=?");
      $stmt->bind_param("s",$email);
      $stmt->execute();
      $stmt->bind_result($id,$hash,$role);
      if($stmt->fetch() && password_verify($password,$hash)){
        $_SESSION['user_id']=$id;
        $_SESSION['email']=$email;
        $_SESSION['role']=$role;
        header("Location: ../member_dashboard.php");
        exit;
      }else{
        $error="Invalid login";
      }
    }
  }
}
?>
<!DOCTYPE html>
<html>
<head><title>Login | Register</title></head>
<body style="background:#eee;font-family:Arial;">
<div style="width:400px;margin:60px auto;background:#fff;padding:20px;border-radius:8px;">
<h2 style="color:#0d47a1;">Member Access</h2>
<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
<?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>

<form method="POST">
<input name="fullname" placeholder="Full Name (Register only)" style="width:100%;margin:5px 0;"><br>
<input name="email" type="email" placeholder="Gmail Address" required style="width:100%;margin:5px 0;"><br>
<input name="password" type="password" placeholder="Password" required style="width:100%;margin:5px 0;"><br>
<button name="login" style="background:#0d47a1;color:#fff;padding:8px;border:none;">Login</button>
<button name="register" style="background:#ffd700;color:#000;padding:8px;border:none;">Register</button>
</form>
</div>
</body>
</html>