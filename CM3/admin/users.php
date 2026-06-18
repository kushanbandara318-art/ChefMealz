<?php
session_start();include '../db/session.php';include '../db/connection.php';
$pageTitle='Users';$msg=$err='';
if(isset($_GET['delete'])){$id=(int)$_GET['delete'];if($id!=$_SESSION['admin_id']){mysqli_query($conn,"DELETE FROM users WHERE id=$id");$msg='User deleted.';}else{$err='Cannot delete your own account.';}}
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=(int)($_POST['id']??0);
    $name=mysqli_real_escape_string($conn,trim($_POST['full_name']));
    $email=mysqli_real_escape_string($conn,trim($_POST['email']));
    $phone=mysqli_real_escape_string($conn,trim($_POST['phone']));
    $role=in_array($_POST['role'],['admin','customer'])?$_POST['role']:'customer';
    $address=mysqli_real_escape_string($conn,trim($_POST['address']));
    $status=in_array($_POST['status'],['active','inactive'])?$_POST['status']:'active';
    if($id>0){
        $sql="UPDATE users SET full_name='$name',email='$email',phone='$phone',role='$role',address='$address',status='$status' WHERE id=$id";
        if(!empty($_POST['password'])){$h=password_hash($_POST['password'],PASSWORD_DEFAULT);$sql="UPDATE users SET full_name='$name',email='$email',phone='$phone',role='$role',address='$address',status='$status',password='$h' WHERE id=$id";}
        mysqli_query($conn,$sql);$msg='User updated.';
    }else{
        if(empty($_POST['password'])){$err='Password required.';}
        else{$h=password_hash($_POST['password'],PASSWORD_DEFAULT);$chk=mysqli_fetch_row(mysqli_query($conn,"SELECT id FROM users WHERE email='$email'"));if($chk){$err='Email exists.';}else{mysqli_query($conn,"INSERT INTO users(full_name,email,phone,password,role,address,status)VALUES('$name','$email','$phone','$h','$role','$address','$status')");$msg='User added.';}}
    }
}
$edit=null;if(isset($_GET['edit'])){$edit=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id=".(int)$_GET['edit']));}
$q=isset($_GET['q'])?mysqli_real_escape_string($conn,$_GET['q']):'';
$rf=isset($_GET['role'])?mysqli_real_escape_string($conn,$_GET['role']):'';
$w="WHERE 1=1";if($q)$w.=" AND (full_name LIKE '%$q%' OR email LIKE '%$q%')";if($rf)$w.=" AND role='$rf'";
$users=mysqli_query($conn,"SELECT * FROM users $w ORDER BY created_at DESC");
include '../db/header.php';?>
<div class="topbar"><div><div style="font-size:17px;font-weight:700">User Management</div><div style="font-size:12px;color:var(--muted)">Manage Admins &amp; Customers</div></div></div>
<div class="content">
<?php if($msg):?><div class="al al-ok">✅ <?=htmlspecialchars($msg)?></div><?php endif;?>
<?php if($err):?><div class="al al-err">❌ <?=htmlspecialchars($err)?></div><?php endif;?>
<div class="tbl-wrap">
  <div class="tbl-top"><h3>All Users (<?=mysqli_num_rows($users)?>)</h3>
    <div class="tbl-acts">
      <form method="GET" style="display:flex;gap:8px">
        <input class="srch" name="q" placeholder="🔍 Search..." value="<?=htmlspecialchars($q)?>">
        <select class="fsel" name="role" onchange="this.form.submit()">
          <option value="">All Roles</option>
          <option value="admin" <?=$rf==='admin'?'selected':''?>>Admin</option>
          <option value="customer" <?=$rf==='customer'?'selected':''?>>Customer</option>
        </select>
        <button class="btn-sm" type="submit">Go</button>
      </form>
    </div>
  </div>
  <table><thead><tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead><tbody>
  <?php mysqli_data_seek($users,0);while($u=mysqli_fetch_assoc($users)):$rc=$u['role']==='admin'?'bo':'bb';$sc=$u['status']==='active'?'bg':'br';?>
  <tr>
    <td class="td-m"><?=$u['id']?></td>
    <td class="td-b"><?=htmlspecialchars($u['full_name'])?></td>
    <td style="font-size:12px"><?=htmlspecialchars($u['email'])?></td>
    <td style="font-size:12px"><?=htmlspecialchars($u['phone'])?></td>
    <td><span class="badge <?=$rc?>"><?=ucfirst($u['role'])?></span></td>
    <td><span class="badge <?=$sc?>"><?=ucfirst($u['status'])?></span></td>
    <td>
      <a href="users.php?edit=<?=$u['id']?>" class="abt">✏️ Edit</a>
      <?php if($u['id']!=$_SESSION['admin_id']):?><a href="users.php?delete=<?=$u['id']?>" class="abt del" onclick="return confirm('Delete?')">🗑️</a><?php endif;?>
    </td>
  </tr>
  <?php endwhile;?></tbody></table>
</div>
<div class="card">
  <h3><?=$edit?'✏️ Edit — '.htmlspecialchars($edit['full_name']):'➕ Add New User'?></h3>
  <form method="POST">
    <?php if($edit):?><input type="hidden" name="id" value="<?=$edit['id']?>"><?php endif;?>
    <div class="fr">
      <div class="fg"><label>Full Name *</label><input class="fi" name="full_name" required value="<?=htmlspecialchars($edit['full_name']??'')?>"></div>
      <div class="fg"><label>Email *</label><input class="fi" type="email" name="email" required value="<?=htmlspecialchars($edit['email']??'')?>"></div>
      <div class="fg"><label>Phone</label><input class="fi" name="phone" value="<?=htmlspecialchars($edit['phone']??'')?>"></div>
      <div class="fg"><label>Password <?=$edit?'(blank=keep)':' *'?></label><input class="fi" type="password" name="password"></div>
      <div class="fg"><label>Role</label><select class="fi" name="role"><option value="customer" <?=($edit['role']??'')==='customer'?'selected':''?>>Customer</option><option value="admin" <?=($edit['role']??'')==='admin'?'selected':''?>>Admin</option></select></div>
      <div class="fg"><label>Status</label><select class="fi" name="status"><option value="active" <?=($edit['status']??'')==='active'?'selected':''?>>Active</option><option value="inactive" <?=($edit['status']??'')==='inactive'?'selected':''?>>Inactive</option></select></div>
    </div>
    <div class="fg"><label>Address</label><input class="fi" name="address" value="<?=htmlspecialchars($edit['address']??'')?>"></div>
    <div style="display:flex;gap:10px;margin-top:6px">
      <button class="btn-save" type="submit"><?=$edit?'Update':'Add User'?></button>
      <?php if($edit):?><a href="users.php" class="btn-cancel">Cancel</a><?php endif;?>
    </div>
  </form>
</div>
</div>
<?php include '../db/footer.php';?>
