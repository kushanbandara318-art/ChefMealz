<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if(isset($_SESSION['admin_id'])){ header('Location: dashboard.php'); exit(); }
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $conn = mysqli_connect('localhost','root','','chefmealz_db');
    if(!$conn){
        $error='Database connection failed: '.mysqli_connect_error();
    } else {
        $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
        $password = $_POST['password'];
        $res  = mysqli_query($conn,"SELECT * FROM users WHERE email='$email' AND role='admin' AND status='active' LIMIT 1");
        $user = $res ? mysqli_fetch_assoc($res) : null;
        if($user && password_verify($password,$user['password'])){
            $_SESSION['admin_id']   = $user['id'];
            $_SESSION['admin_name'] = $user['full_name'];
            $_SESSION['admin_email']= $user['email'];
            header('Location: dashboard.php'); exit();
        } elseif (!$user) {
            $error='No admin account found with that email. Run setup.php first.';
        } else {
            $error='Incorrect password.';
        }
    }
}
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>ChefMealz Admin Login</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Poppins',sans-serif;background:#0f0f0f;display:flex;align-items:center;justify-content:center;min-height:100vh;}
.box{background:#1a1a1a;border:1px solid #2e2e2e;border-radius:20px;padding:44px 40px;width:420px;max-width:94vw;}
.logo{text-align:center;margin-bottom:30px;}
.logo-i{font-size:36px;background:#FF5200;border-radius:14px;display:inline-flex;align-items:center;justify-content:center;width:68px;height:68px;margin-bottom:12px;}
.logo h2{font-size:22px;font-weight:800;color:#FF5200;}
.logo p{font-size:12px;color:#555;margin-top:4px;}
.err{background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);color:#fca5a5;padding:12px;border-radius:8px;font-size:13px;margin-bottom:16px;}
label{display:block;font-size:12px;font-weight:600;color:#888;margin-bottom:6px;}
input{width:100%;background:#242424;border:1px solid #333;color:#f0f0f0;padding:12px 14px;border-radius:9px;font-size:13px;font-family:'Poppins',sans-serif;outline:none;margin-bottom:14px;transition:border-color .2s;}
input:focus{border-color:#FF5200;}
.btn{width:100%;background:#FF5200;color:#fff;border:none;padding:13px;border-radius:9px;font-size:14px;font-weight:700;font-family:'Poppins',sans-serif;cursor:pointer;}
.btn:hover{background:#cc4200;}
.hint{text-align:center;font-size:12px;color:#444;margin-top:14px;}
.hint a{color:#FF5200;}
</style>
</head>
<body>
<div class="box">
  <div class="logo"><div class="logo-i">🍳</div><h2>ChefMealz</h2><p>Webmaster Admin Panel</p></div>
  <?php if($error):?><div class="err">⚠️ <?=htmlspecialchars($error)?></div><?php endif;?>
  <form method="POST">
    <label>Email Address</label>
    <input type="email" name="email" placeholder="admin@chefmealz.lk" required value="<?=isset($_POST['email'])?htmlspecialchars($_POST['email']):'admin@chefmealz.lk'?>">
    <label>Password</label>
    <input type="password" name="password" placeholder="••••••••" required value="admin123">
    <button type="submit" class="btn">Sign In →</button>
  </form>
  <p class="hint">First time? Run <a href="../setup.php">setup.php</a> first</p>
</div>
</body></html>
