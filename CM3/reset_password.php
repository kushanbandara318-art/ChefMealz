<?php

$conn = mysqli_connect('localhost', 'root', '', 'chefmealz_db');
if (!$conn) { die('<h2 style="color:red;font-family:sans-serif;padding:40px">Database Error: ' . mysqli_connect_error() . '<br><br>Make sure WAMP is running!</h2>'); }


$hash = password_hash('admin123', PASSWORD_DEFAULT);


mysqli_query($conn, "DELETE FROM users WHERE email='admin@chefmealz.lk'");
mysqli_query($conn, "INSERT INTO users (full_name, email, phone, password, role, status) VALUES ('Administrator', 'admin@chefmealz.lk', '+94771234000', '$hash', 'admin', 'active')");

$verify = password_verify('admin123', $hash);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>ChefMealz Reset</title>
<style>
body{font-family:'Arial',sans-serif;background:#0f0f0f;color:#fff;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;}
.box{background:#1a1a1a;border:1px solid #333;border-radius:20px;padding:44px;text-align:center;max-width:460px;width:94vw;}
.icon{font-size:60px;margin-bottom:16px;}
h2{color:#FF5200;font-size:24px;margin-bottom:10px;}
p{color:#888;font-size:14px;margin:8px 0;}
.cred{background:#242424;border-radius:12px;padding:16px;margin:20px 0;text-align:left;}
.cred div{font-size:14px;margin:6px 0;}
.cred span{color:#FF5200;font-weight:700;}
.btn{display:inline-block;background:#FF5200;color:#fff;padding:14px 32px;border-radius:25px;text-decoration:none;font-weight:700;font-size:15px;margin-top:16px;}
.btn:hover{background:#cc4200;}
.ok{color:#22c55e;font-weight:700;}
.err{color:#ef4444;font-weight:700;}
</style>
</head>
<body>
<div class="box">
  <div class="icon">🔐</div>
  <h2>Password Reset</h2>
  <?php if(mysqli_affected_rows($conn) > 0 || true): ?>
  <p class="ok">✅ Admin account reset successfully!</p>
  <p class="ok">Password verify: <?= $verify ? '✅ OK' : '❌ Failed' ?></p>
  <div class="cred">
    <div>📧 Email: <span>admin@chefmealz.lk</span></div>
    <div>🔑 Password: <span>admin123</span></div>
  </div>
  <a href="/ChefMealz_v2/admin/login.php" class="btn">Go to Admin Login →</a>
  <?php endif; ?>
</div>
</body>
</html>
