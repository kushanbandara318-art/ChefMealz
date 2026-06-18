<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>ChefMealz Setup</title>
<style>
body{font-family:Arial,sans-serif;background:#0f0f0f;color:#fff;padding:40px;max-width:700px;margin:0 auto;}
.box{background:#1a1a1a;border:1px solid #333;border-radius:14px;padding:24px;margin-bottom:16px;}
h2{color:#FF5200;}
.ok{color:#22c55e;font-weight:700;}
.err{color:#ef4444;font-weight:700;}
.cred{background:#242424;border-radius:10px;padding:14px;margin:10px 0;}
.cred span{color:#FF5200;font-weight:700;}
a.btn{display:inline-block;background:#FF5200;color:#fff;padding:14px 32px;border-radius:25px;text-decoration:none;font-weight:700;margin-top:10px;}
</style>
</head>
<body>
<h1>🍳 ChefMealz Setup &amp; Diagnostic</h1>

<div class="box">
<h2>Step 1: Database Connection</h2>
<?php
$conn = @mysqli_connect('localhost','root','');
if (!$conn) {
    echo '<p class="err">❌ Cannot connect to MySQL server: '.mysqli_connect_error().'</p>';
    echo '<p>Make sure WAMP is running (icon should be green).</p>';
} else {
    echo '<p class="ok">✅ Connected to MySQL server</p>';

    
    if (mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS chefmealz_db")) {
        echo '<p class="ok">✅ Database "chefmealz_db" exists</p>';
    }
    mysqli_select_db($conn, 'chefmealz_db');

    
    $res = mysqli_query($conn, "SHOW TABLES LIKE 'users'");
    if (mysqli_num_rows($res) == 0) {
        echo '<p class="err">❌ Tables not found. Importing chefmealz_db.sql now...</p>';
        $sql = file_get_contents(__DIR__.'/chefmealz_db.sql');
        $queries = array_filter(array_map('trim', explode(';', $sql)));
        $count = 0;
        foreach ($queries as $q) {
            if (empty($q) || substr($q,0,2)=='--') continue;
            if (@mysqli_query($conn, $q)) $count++;
        }
        echo "<p class='ok'>✅ Imported $count queries</p>";
    } else {
        echo '<p class="ok">✅ Tables already exist</p>';
    }
}
?>
</div>

<div class="box">
<h2>Step 2: Admin Account Reset</h2>
<?php
if ($conn) {
    mysqli_select_db($conn, 'chefmealz_db');
    $hash = password_hash('admin123', PASSWORD_DEFAULT);

    
    mysqli_query($conn, "DELETE FROM users WHERE email='admin@chefmealz.lk'");

    
    $ok = mysqli_query($conn, "INSERT INTO users (full_name,email,phone,password,role,status) VALUES ('Administrator','admin@chefmealz.lk','+94771234000','$hash','admin','active')");

    if ($ok) {
        echo '<p class="ok">✅ Admin account created</p>';
        
        $check = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE email='admin@chefmealz.lk'"));
        $verify = password_verify('admin123', $check['password']);
        echo '<p>Stored hash: <code style="font-size:11px">'.$check['password'].'</code></p>';
        echo '<p>Verification test: '.($verify ? '<span class="ok">✅ PASS</span>' : '<span class="err">❌ FAIL</span>').'</p>';
        echo '<p>PHP version: '.PHP_VERSION.'</p>';
    } else {
        echo '<p class="err">❌ Insert failed: '.mysqli_error($conn).'</p>';
    }
}
?>
</div>

<div class="box">
<h2>Step 3: Login</h2>
<div class="cred">
📧 Email: <span>admin@chefmealz.lk</span><br>
🔑 Password: <span>admin123</span>
</div>
<a href="admin/login.php" class="btn">Go to Admin Login →</a>
</div>

</body>
</html>
