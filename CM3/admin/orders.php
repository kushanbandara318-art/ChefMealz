<?php
session_start();include '../db/session.php';include '../db/connection.php';
$pageTitle='Orders';$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['update_status'])){
    $id=(int)$_POST['order_id'];$s=mysqli_real_escape_string($conn,$_POST['status']);
    mysqli_query($conn,"UPDATE orders SET status='$s' WHERE id=$id");$msg='Status updated.';
}
$sf=isset($_GET['status'])?mysqli_real_escape_string($conn,$_GET['status']):'';
$q=isset($_GET['q'])?mysqli_real_escape_string($conn,$_GET['q']):'';
$w="WHERE 1=1";if($sf)$w.=" AND o.status='$sf'";if($q)$w.=" AND (o.order_code LIKE '%$q%' OR u.full_name LIKE '%$q%')";
$orders=mysqli_query($conn,"SELECT o.*,u.full_name,u.phone FROM orders o LEFT JOIN users u ON o.user_id=u.id $w ORDER BY o.created_at DESC");
include '../db/header.php';?>
<div class="topbar"><div><div style="font-size:17px;font-weight:700">Order Management</div><div style="font-size:12px;color:var(--muted)">Track and update all orders</div></div></div>
<div class="content">
<?php if($msg):?><div class="al al-ok">✅ <?=$msg?></div><?php endif;?>
<div class="stats" style="grid-template-columns:repeat(5,1fr);margin-bottom:16px">
<?php foreach(['pending'=>['🕐','Pending'],'confirmed'=>['✅','Confirmed'],'preparing'=>['🍳','Preparing'],'on_the_way'=>['🛵','On the Way'],'delivered'=>['📦','Delivered']] as $s=>$i):
$cnt=mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM orders WHERE status='$s'"))[0];?>
<div class="stat"><div class="stat-ico"><?=$i[0]?></div><div class="stat-n"><?=$cnt?></div><div class="stat-l"><?=$i[1]?></div></div>
<?php endforeach;?>
</div>
<form method="GET" style="display:flex;gap:8px;margin-bottom:14px;flex-wrap:wrap">
  <input class="srch" name="q" placeholder="🔍 Order ID or customer..." value="<?=htmlspecialchars($q)?>">
  <select class="fsel" name="status" onchange="this.form.submit()">
    <option value="">All Status</option>
    <?php foreach(['pending','confirmed','preparing','on_the_way','delivered','cancelled'] as $s):?>
    <option value="<?=$s?>" <?=$sf===$s?'selected':''?>><?=ucwords(str_replace('_',' ',$s))?></option>
    <?php endforeach;?>
  </select>
  <button class="btn-sm" type="submit">Filter</button>
</form>
<div class="tbl-wrap">
  <div class="tbl-top"><h3>Orders (<?=mysqli_num_rows($orders)?>)</h3></div>
  <table><thead><tr><th>Order ID</th><th>Customer</th><th>Total</th><th>Payment</th><th>Date</th><th>Status</th><th>Update</th></tr></thead><tbody>
  <?php $sm=['pending'=>'bo','confirmed'=>'bb','preparing'=>'by','on_the_way'=>'bb','delivered'=>'bg','cancelled'=>'br'];
  while($o=mysqli_fetch_assoc($orders)):?>
  <tr>
    <td class="td-m">#<?=$o['order_code']?></td>
    <td class="td-b"><?=htmlspecialchars($o['full_name']??'Guest')?></td>
    <td class="td-m">LKR <?=number_format($o['total'])?></td>
    <td style="font-size:12px"><?=ucfirst($o['payment_method'])?></td>
    <td style="font-size:12px;color:var(--muted)"><?=date('d M Y',strtotime($o['created_at']))?></td>
    <td><span class="badge <?=$sm[$o['status']]?>"><?=ucwords(str_replace('_',' ',$o['status']))?></span></td>
    <td>
      <form method="POST" style="display:flex;gap:6px">
        <input type="hidden" name="order_id" value="<?=$o['id']?>">
        <select class="fsel" name="status" style="font-size:11px;padding:4px 8px">
          <?php foreach(['pending','confirmed','preparing','on_the_way','delivered','cancelled'] as $st):?>
          <option value="<?=$st?>" <?=$o['status']===$st?'selected':''?>><?=ucwords(str_replace('_',' ',$st))?></option>
          <?php endforeach;?>
        </select>
        <button class="abt" name="update_status" value="1" type="submit">✓</button>
      </form>
    </td>
  </tr>
  <?php endwhile;?></tbody></table>
</div>
</div>
<?php include '../db/footer.php';?>
