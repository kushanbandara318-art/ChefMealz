<?php
session_start(); include '../db/session.php'; include '../db/connection.php';
$pageTitle='Dashboard';
$tot_orders = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM orders WHERE DATE(created_at)=CURDATE()"))[0];
$revenue    = mysqli_fetch_row(mysqli_query($conn,"SELECT COALESCE(SUM(total),0) FROM orders WHERE status!='cancelled'"))[0];
$tot_users  = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM users WHERE role='customer'"))[0];
$pending    = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM orders WHERE status='pending'"))[0];
$recent     = mysqli_query($conn,"SELECT o.*,u.full_name FROM orders o LEFT JOIN users u ON o.user_id=u.id ORDER BY o.created_at DESC LIMIT 6");
include '../db/header.php';
?>
<div class="topbar">
  <div><div style="font-size:17px;font-weight:700">Dashboard</div><div style="font-size:12px;color:var(--muted)">Welcome, <?=htmlspecialchars($_SESSION['admin_name'])?></div></div>
  <div class="tb-r"><a href="products.php" class="btn-sm pri">+ Add Product</a></div>
</div>
<div class="content">
  <div class="stats">
    <div class="stat"><div class="stat-ico">📦</div><div class="stat-n"><?=$tot_orders?></div><div class="stat-l">Orders Today</div></div>
    <div class="stat"><div class="stat-ico">💰</div><div class="stat-n">LKR <?=number_format($revenue)?></div><div class="stat-l">Total Revenue</div></div>
    <div class="stat"><div class="stat-ico">👥</div><div class="stat-n"><?=$tot_users?></div><div class="stat-l">Customers</div></div>
    <div class="stat"><div class="stat-ico">🕐</div><div class="stat-n"><?=$pending?></div><div class="stat-l">Pending Orders</div></div>
  </div>
  <div class="tbl-wrap">
    <div class="tbl-top"><h3>📋 Recent Orders</h3><a href="orders.php" class="btn-sm">View All</a></div>
    <table><thead><tr><th>Order ID</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr></thead><tbody>
    <?php
    $sc=['pending'=>'bo','confirmed'=>'bb','preparing'=>'by','on_the_way'=>'bb','delivered'=>'bg','cancelled'=>'br'];
    $sl=['pending'=>'Pending','confirmed'=>'Confirmed','preparing'=>'Preparing','on_the_way'=>'On the Way','delivered'=>'Delivered','cancelled'=>'Cancelled'];
    while($o=mysqli_fetch_assoc($recent)):?>
    <tr>
      <td class="td-m">#<?=$o['order_code']?></td>
      <td class="td-b"><?=htmlspecialchars($o['full_name']??'Guest')?></td>
      <td class="td-m">LKR <?=number_format($o['total'])?></td>
      <td><span class="badge <?=$sc[$o['status']]?>"><?=$sl[$o['status']]?></span></td>
      <td style="font-size:12px;color:var(--muted)"><?=date('d M Y',strtotime($o['created_at']))?></td>
    </tr>
    <?php endwhile;?>
    </tbody></table>
  </div>
</div>
<?php include '../db/footer.php';?>
