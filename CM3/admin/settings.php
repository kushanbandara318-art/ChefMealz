<?php
session_start();include '../db/session.php';include '../db/connection.php';
$pageTitle='Settings';$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['change_password'])){
    $curr=$_POST['current_password'];$new=$_POST['new_password'];$conf=$_POST['confirm_password'];
    $u=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id=".$_SESSION['admin_id']));
    if(!password_verify($curr,$u['password'])){$msg='<div class="al al-err">❌ Current password wrong.</div>';}
    elseif($new!==$conf){$msg='<div class="al al-err">❌ Passwords do not match.</div>';}
    else{$h=password_hash($new,PASSWORD_DEFAULT);mysqli_query($conn,"UPDATE users SET password='$h' WHERE id=".$_SESSION['admin_id']);$msg='<div class="al al-ok">✅ Password updated.</div>';}
}
include '../db/header.php';?>
<div class="topbar"><div><div style="font-size:17px;font-weight:700">Settings</div></div></div>
<div class="content">
<?=($msg??'')?>
<div class="two">
<div class="card"><h3>🔐 Change Password</h3>
<form method="POST">
  <div class="fg"><label>Current Password</label><input class="fi" type="password" name="current_password" required></div>
  <div class="fg"><label>New Password</label><input class="fi" type="password" name="new_password" required></div>
  <div class="fg"><label>Confirm Password</label><input class="fi" type="password" name="confirm_password" required></div>
  <button class="btn-save" name="change_password" value="1">Update Password</button>
</form></div>
<div class="card"><h3>ℹ️ System Info</h3>
<table style="width:100%">
<tr><td style="padding:10px 0;color:var(--muted);font-size:13px">PHP</td><td style="font-size:13px"><?=PHP_VERSION?></td></tr>
<tr><td style="padding:10px 0;color:var(--muted);font-size:13px">Database</td><td style="font-size:13px">chefmealz_db (MySQL)</td></tr>
<tr><td style="padding:10px 0;color:var(--muted);font-size:13px">Admin</td><td style="font-size:13px"><?=htmlspecialchars($_SESSION['admin_name'])?></td></tr>
<tr><td style="padding:10px 0;color:var(--muted);font-size:13px">Server</td><td style="font-size:13px">WAMP Localhost</td></tr>
</table></div>
</div></div>
<?php include '../db/footer.php';?>
