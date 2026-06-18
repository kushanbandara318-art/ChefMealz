<?php
session_start();include '../db/session.php';include '../db/connection.php';
$pageTitle='Products';$msg=$err='';
if(isset($_GET['delete'])){mysqli_query($conn,"DELETE FROM products WHERE id=".(int)$_GET['delete']);$msg='Product deleted.';}
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=(int)($_POST['id']??0);
    $name=mysqli_real_escape_string($conn,trim($_POST['name']));
    $cat=(int)$_POST['category_id'];
    $desc=mysqli_real_escape_string($conn,trim($_POST['description']));
    $price=(float)$_POST['price'];
    $tag=mysqli_real_escape_string($conn,trim($_POST['tag']));
    $status=in_array($_POST['status'],['available','unavailable'])?$_POST['status']:'available';
    $image=mysqli_real_escape_string($conn,trim($_POST['existing_image']??'default.jpg'));
    if(!empty($_FILES['image']['name'])){$ext=pathinfo($_FILES['image']['name'],PATHINFO_EXTENSION);$fname='prod_'.time().'.'.$ext;move_uploaded_file($_FILES['image']['tmp_name'],'../'.$fname);$image=$fname;}
    if($id>0){mysqli_query($conn,"UPDATE products SET name='$name',category_id=$cat,description='$desc',price=$price,tag='$tag',status='$status',image='$image' WHERE id=$id");$msg='Product updated.';}
    else{mysqli_query($conn,"INSERT INTO products(name,category_id,description,price,tag,status,image)VALUES('$name',$cat,'$desc',$price,'$tag','$status','$image')");$msg='Product added.';}
}
$edit=null;if(isset($_GET['edit'])){$edit=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM products WHERE id=".(int)$_GET['edit']));}
$q=isset($_GET['q'])?mysqli_real_escape_string($conn,$_GET['q']):'';
$cf=isset($_GET['cat'])?(int)$_GET['cat']:0;
$w="WHERE 1=1";if($q)$w.=" AND p.name LIKE '%$q%'";if($cf)$w.=" AND p.category_id=$cf";
$products=mysqli_query($conn,"SELECT p.*,c.name as cname FROM products p LEFT JOIN categories c ON p.category_id=c.id $w ORDER BY p.id DESC");
$cats=mysqli_query($conn,"SELECT * FROM categories WHERE status='active' ORDER BY name");
$ca=[];while($c=mysqli_fetch_assoc($cats))$ca[]=$c;
include '../db/header.php';?>
<div class="topbar"><div><div style="font-size:17px;font-weight:700">Product Management</div><div style="font-size:12px;color:var(--muted)">Add, edit and delete menu items</div></div></div>
<div class="content">
<?php if($msg):?><div class="al al-ok">✅ <?=htmlspecialchars($msg)?></div><?php endif;?>
<form method="GET" style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap">
  <input class="srch" name="q" placeholder="🔍 Search..." value="<?=htmlspecialchars($q)?>">
  <select class="fsel" name="cat" onchange="this.form.submit()">
    <option value="">All Categories</option>
    <?php foreach($ca as $c):?><option value="<?=$c['id']?>" <?=$cf==$c['id']?'selected':''?>><?=htmlspecialchars($c['name'])?></option><?php endforeach;?>
  </select>
  <button class="btn-sm" type="submit">Filter</button>
</form>
<div class="tbl-wrap">
  <div class="tbl-top"><h3>Products (<?=mysqli_num_rows($products)?>)</h3></div>
  <table><thead><tr><th>#</th><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Status</th><th>Actions</th></tr></thead><tbody>
  <?php while($p=mysqli_fetch_assoc($products)):$sc=$p['status']==='available'?'bg':'br';?>
  <tr>
    <td class="td-m"><?=$p['id']?></td>
    <td><img src="../<?=htmlspecialchars($p['image'])?>" onerror="this.src='https://via.placeholder.com/44x44/1a1a1a/FF5200?text=F'" style="width:44px;height:44px;border-radius:8px;object-fit:cover"></td>
    <td class="td-b"><?=htmlspecialchars($p['name'])?></td>
    <td><?=htmlspecialchars($p['cname']??'—')?></td>
    <td class="td-m">LKR <?=number_format($p['price'],2)?></td>
    <td><span class="badge <?=$sc?>"><?=ucfirst($p['status'])?></span></td>
    <td><a href="products.php?edit=<?=$p['id']?>" class="abt">✏️ Edit</a><a href="products.php?delete=<?=$p['id']?>" class="abt del" onclick="return confirm('Delete?')">🗑️</a></td>
  </tr>
  <?php endwhile;?></tbody></table>
</div>
<div class="card">
  <h3><?=$edit?'✏️ Edit — '.htmlspecialchars($edit['name']):'➕ Add New Product'?></h3>
  <form method="POST" enctype="multipart/form-data">
    <?php if($edit):?><input type="hidden" name="id" value="<?=$edit['id']?>"><input type="hidden" name="existing_image" value="<?=htmlspecialchars($edit['image'])?>"> <?php endif;?>
    <div class="fr">
      <div class="fg"><label>Name *</label><input class="fi" name="name" required value="<?=htmlspecialchars($edit['name']??'')?>"></div>
      <div class="fg"><label>Category</label><select class="fi" name="category_id"><?php foreach($ca as $c):?><option value="<?=$c['id']?>" <?=($edit['category_id']??0)==$c['id']?'selected':''?>><?=htmlspecialchars($c['icon'].' '.$c['name'])?></option><?php endforeach;?></select></div>
      <div class="fg"><label>Price (LKR) *</label><input class="fi" type="number" step="0.01" name="price" required value="<?=$edit['price']??''?>"></div>
      <div class="fg"><label>Tag</label><input class="fi" name="tag" value="<?=htmlspecialchars($edit['tag']??'')?>"></div>
      <div class="fg"><label>Status</label><select class="fi" name="status"><option value="available" <?=($edit['status']??'')==='available'?'selected':''?>>Available</option><option value="unavailable" <?=($edit['status']??'')==='unavailable'?'selected':''?>>Unavailable</option></select></div>
      <div class="fg"><label>Image</label><input class="fi" type="file" name="image" accept="image/*"></div>
    </div>
    <div class="fg"><label>Description</label><textarea class="fi" name="description" rows="3"><?=htmlspecialchars($edit['description']??'')?></textarea></div>
    <div style="display:flex;gap:10px;margin-top:6px">
      <button class="btn-save" type="submit"><?=$edit?'Update':'Add Product'?></button>
      <?php if($edit):?><a href="products.php" class="btn-cancel">Cancel</a><?php endif;?>
    </div>
  </form>
</div>
</div>
<?php include '../db/footer.php';?>
