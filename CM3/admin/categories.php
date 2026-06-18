<?php
session_start();include '../db/session.php';include '../db/connection.php';
$pageTitle='Categories';$msg=$err='';
if(isset($_GET['delete'])){mysqli_query($conn,"DELETE FROM categories WHERE id=".(int)$_GET['delete']);$msg='Deleted.';}
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=(int)($_POST['id']??0);$n=mysqli_real_escape_string($conn,trim($_POST['name']));
    $i=mysqli_real_escape_string($conn,trim($_POST['icon']));$d=mysqli_real_escape_string($conn,trim($_POST['description']));
    $s=in_array($_POST['status'],['active','inactive'])?$_POST['status']:'active';
    if(empty($n)){$err='Name required.';}
    elseif($id>0){mysqli_query($conn,"UPDATE categories SET name='$n',icon='$i',description='$d',status='$s' WHERE id=$id");$msg='Updated.';}
    else{mysqli_query($conn,"INSERT INTO categories(name,icon,description,status)VALUES('$n','$i','$d','$s')");$msg='Added.';}
}
$edit=null;if(isset($_GET['edit'])){$edit=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM categories WHERE id=".(int)$_GET['edit']));}
$cats=mysqli_query($conn,"SELECT c.*,(SELECT COUNT(*) FROM products WHERE category_id=c.id) as pc FROM categories c ORDER BY c.name");
include '../db/header.php';?>
<div class="topbar"><div><div style="font-size:17px;font-weight:700">Category Management</div></div></div>
<div class="content">
<?php if($msg):?><div class="al al-ok">✅ <?=$msg?></div><?php endif;?>
<?php if($err):?><div class="al al-err">❌ <?=$err?></div><?php endif;?>
<div class="two">
<div><div class="tbl-wrap"><div class="tbl-top"><h3>Categories</h3></div>
<table><thead><tr><th>Icon</th><th>Name</th><th>Products</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php while($c=mysqli_fetch_assoc($cats)):?>
<tr><td style="font-size:20px;text-align:center"><?=htmlspecialchars($c['icon'])?></td><td class="td-b"><?=htmlspecialchars($c['name'])?></td>
<td style="text-align:center"><?=$c['pc']?></td><td><span class="badge <?=$c['status']==='active'?'bg':'br'?>"><?=ucfirst($c['status'])?></span></td>
<td><a href="categories.php?edit=<?=$c['id']?>" class="abt">✏️</a><a href="categories.php?delete=<?=$c['id']?>" class="abt del" onclick="return confirm('Delete?')">🗑️</a></td>
</tr><?php endwhile;?></tbody></table></div></div>
<div><div class="card"><h3><?=$edit?'✏️ Edit':'➕ Add Category'?></h3>
<form method="POST">
  <?php if($edit):?><input type="hidden" name="id" value="<?=$edit['id']?>"><?php endif;?>
  <div class="fg"><label>Name *</label><input class="fi" name="name" required value="<?=htmlspecialchars($edit['name']??'')?>"></div>
  <div class="fg"><label>Icon</label><input class="fi" name="icon" value="<?=htmlspecialchars($edit['icon']??'🍽️')?>"></div>
  <div class="fg"><label>Description</label><input class="fi" name="description" value="<?=htmlspecialchars($edit['description']??'')?>"></div>
  <div class="fg"><label>Status</label><select class="fi" name="status"><option value="active" <?=($edit['status']??'')==='active'?'selected':''?>>Active</option><option value="inactive" <?=($edit['status']??'')==='inactive'?'selected':''?>>Inactive</option></select></div>
  <div style="display:flex;gap:10px"><button class="btn-save" type="submit"><?=$edit?'Update':'Add'?></button><?php if($edit):?><a href="categories.php" class="btn-cancel">Cancel</a><?php endif;?></div>
</form></div></div>
</div></div>
<?php include '../db/footer.php';?>
