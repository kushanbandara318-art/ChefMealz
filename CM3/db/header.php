<?php
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ChefMealz Admin - <?= htmlspecialchars($pageTitle ?? 'Dashboard') ?></title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
:root{--orange:#FF5200;--orange-dark:#cc4200;--og-light:rgba(255,82,0,0.12);--dark:#0f0f0f;--s1:#1a1a1a;--s2:#242424;--s3:#2e2e2e;--border:#333;--text:#f0f0f0;--muted:#888;--green:#22c55e;--red:#ef4444;--blue:#3b82f6;--yellow:#f59e0b;--sw:240px;--r:12px;}
body{font-family:'Poppins',sans-serif;background:var(--dark);color:var(--text);display:flex;min-height:100vh;}
a{text-decoration:none;color:inherit;}
button,input,select,textarea{font-family:'Poppins',sans-serif;}
::-webkit-scrollbar{width:5px;}::-webkit-scrollbar-thumb{background:var(--orange);border-radius:3px;}

.sb{width:var(--sw);background:var(--s1);border-right:1px solid var(--border);position:fixed;top:0;left:0;bottom:0;display:flex;flex-direction:column;z-index:100;}
.sb-logo{padding:20px 18px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:10px;}
.sb-icon{width:38px;height:38px;border-radius:10px;background:var(--orange);display:flex;align-items:center;justify-content:center;font-size:20px;}
.sb-name{font-size:16px;font-weight:800;color:var(--orange);}
.sb-sub{font-size:10px;color:var(--muted);}
.sb-nav{flex:1;padding:14px 10px;overflow-y:auto;}
.sb-lbl{font-size:10px;font-weight:700;color:var(--muted);letter-spacing:1.5px;text-transform:uppercase;padding:12px 10px 5px;}
.sb-a{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:8px;font-size:13px;font-weight:500;color:var(--muted);transition:all .2s;margin-bottom:2px;}
.sb-a:hover{background:var(--s2);color:var(--text);}
.sb-a.on{background:var(--og-light);color:var(--orange);font-weight:600;}
.sb-a .ic{font-size:15px;width:20px;text-align:center;}
.sb-user{padding:14px 16px;border-top:1px solid var(--border);display:flex;align-items:center;gap:10px;}
.sb-av{width:34px;height:34px;border-radius:50%;background:var(--orange);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;}

.main{margin-left:var(--sw);flex:1;display:flex;flex-direction:column;}
.topbar{background:var(--s1);border-bottom:1px solid var(--border);padding:0 28px;height:60px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50;}
.tb-r{display:flex;align-items:center;gap:10px;}
.btn-sm{background:var(--s2);border:1px solid var(--border);color:var(--text);padding:7px 14px;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;transition:all .2s;text-decoration:none;display:inline-flex;align-items:center;gap:6px;}
.btn-sm:hover{border-color:var(--orange);color:var(--orange);}
.btn-sm.pri{background:var(--orange);border-color:var(--orange);color:#fff;}
.btn-sm.pri:hover{background:var(--orange-dark);}
.content{padding:26px;flex:1;}

.card{background:var(--s1);border:1px solid var(--border);border-radius:var(--r);padding:22px;margin-bottom:18px;}
.card h3{font-size:14px;font-weight:700;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid var(--border);}

.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:22px;}
.stat{background:var(--s1);border:1px solid var(--border);border-radius:var(--r);padding:18px;transition:border-color .2s;}
.stat:hover{border-color:var(--orange);}
.stat-ico{font-size:22px;margin-bottom:8px;}
.stat-n{font-size:26px;font-weight:800;font-family:'JetBrains Mono',monospace;}
.stat-l{font-size:12px;color:var(--muted);margin-top:3px;}

.tbl-wrap{background:var(--s1);border:1px solid var(--border);border-radius:var(--r);overflow:hidden;margin-bottom:18px;}
.tbl-top{padding:14px 18px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--border);}
.tbl-top h3{font-size:14px;font-weight:700;}
.tbl-acts{display:flex;gap:8px;flex-wrap:wrap;}
table{width:100%;border-collapse:collapse;}
thead th{padding:10px 16px;text-align:left;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.8px;background:var(--s2);border-bottom:1px solid var(--border);}
tbody tr{border-bottom:1px solid var(--border);transition:background .15s;}
tbody tr:last-child{border-bottom:none;}
tbody tr:hover{background:var(--s2);}
td{padding:11px 16px;font-size:13px;}
.td-b{font-weight:600;}.td-m{font-family:'JetBrains Mono',monospace;font-size:12px;}

.badge{display:inline-flex;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;}
.bg{background:rgba(34,197,94,.15);color:#22c55e;}.br{background:rgba(239,68,68,.15);color:#ef4444;}
.bo{background:rgba(255,82,0,.15);color:#FF5200;}.bb{background:rgba(59,130,246,.15);color:#3b82f6;}
.by{background:rgba(245,158,11,.15);color:#f59e0b;}

.fg{margin-bottom:14px;}
.fg label{display:block;font-size:12px;font-weight:600;color:var(--muted);margin-bottom:5px;}
.fi{width:100%;background:var(--s2);border:1px solid var(--border);color:var(--text);padding:10px 13px;border-radius:8px;font-size:13px;outline:none;transition:border-color .2s;}
.fi:focus{border-color:var(--orange);}
.fr{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
.btn-save{background:var(--orange);color:#fff;border:none;padding:11px 22px;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;transition:background .2s;}
.btn-save:hover{background:var(--orange-dark);}
.btn-cancel{background:var(--s2);color:var(--muted);border:1px solid var(--border);padding:11px 22px;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;text-decoration:none;display:inline-block;}
.abt{background:none;border:1px solid var(--border);color:var(--muted);padding:4px 10px;border-radius:6px;font-size:11px;cursor:pointer;transition:all .2s;margin-right:4px;text-decoration:none;display:inline-block;}
.abt:hover{border-color:var(--orange);color:var(--orange);}
.abt.del:hover{border-color:var(--red);color:var(--red);}
.srch{background:var(--s2);border:1px solid var(--border);color:var(--text);padding:7px 12px;border-radius:8px;font-size:12px;outline:none;width:200px;}
.srch:focus{border-color:var(--orange);}
.fsel{background:var(--s2);border:1px solid var(--border);color:var(--text);padding:7px 12px;border-radius:8px;font-size:12px;outline:none;cursor:pointer;}
.two{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
.al{padding:11px 15px;border-radius:8px;font-size:13px;margin-bottom:16px;}
.al-ok{background:rgba(34,197,94,.1);border:1px solid rgba(34,197,94,.3);color:#86efac;}
.al-err{background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);color:#fca5a5;}
</style>
</head>
<body>
<aside class="sb">
  <div class="sb-logo">
    <div class="sb-icon">🍳</div>
    <div><div class="sb-name">ChefMealz</div><div class="sb-sub">Admin Panel</div></div>
  </div>
  <nav class="sb-nav">
    <div class="sb-lbl">Main</div>
    <a href="dashboard.php" class="sb-a <?= $pageTitle==='Dashboard'?'on':'' ?>"><span class="ic">📊</span> Dashboard</a>
    <a href="orders.php"    class="sb-a <?= $pageTitle==='Orders'?'on':'' ?>"><span class="ic">📦</span> Orders</a>
    <a href="products.php"  class="sb-a <?= $pageTitle==='Products'?'on':'' ?>"><span class="ic">🍽️</span> Products</a>
    <a href="users.php"     class="sb-a <?= $pageTitle==='Users'?'on':'' ?>"><span class="ic">👥</span> Users</a>
    <div class="sb-lbl">Content</div>
    <a href="faq.php"        class="sb-a <?= $pageTitle==='FAQ'?'on':'' ?>"><span class="ic">❓</span> FAQ</a>
    <a href="categories.php" class="sb-a <?= $pageTitle==='Categories'?'on':'' ?>"><span class="ic">🏷️</span> Categories</a>
    <a href="messages.php"   class="sb-a <?= $pageTitle==='Messages'?'on':'' ?>"><span class="ic">💬</span> Messages</a>
    <div class="sb-lbl">System</div>
    <a href="settings.php"   class="sb-a <?= $pageTitle==='Settings'?'on':'' ?>"><span class="ic">⚙️</span> Settings</a>
    <a href="logout.php"     class="sb-a" style="color:var(--red)"><span class="ic">🚪</span> Logout</a>
  </nav>
  <div class="sb-user">
    <div class="sb-av"><?= strtoupper(substr($_SESSION['admin_name']??'A',0,1)) ?></div>
    <div>
      <div style="font-size:13px;font-weight:600"><?= htmlspecialchars($_SESSION['admin_name']??'Admin') ?></div>
      <div style="font-size:11px;color:var(--muted)">Super Admin</div>
    </div>
  </div>
</aside>
<main class="main">
