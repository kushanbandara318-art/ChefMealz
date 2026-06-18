<?php
session_start();include '../db/session.php';include '../db/connection.php';
$pageTitle='FAQ';$msg=$err='';
if(isset($_GET['delete'])){mysqli_query($conn,"DELETE FROM faq WHERE id=".(int)$_GET['delete']);$msg='FAQ deleted.';}
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=(int)($_POST['id']??0);
    $q=mysqli_real_escape_string($conn,trim($_POST['question']));
    $a=mysqli_real_escape_string($conn,trim($_POST['answer']));
    $s=in_array($_POST['status'],['active','inactive'])?$_POST['status']:'active';
    $so=(int)($_POST['sort_order']??0);
    if(empty($q)||empty($a)){$err='Question and Answer required.';}
    elseif($id>0){mysqli_query($conn,"UPDATE faq SET question='$q',answer='$a',status='$s',sort_order=$so WHERE id=$id");$msg='FAQ updated.';}
    else{mysqli_query($conn,"INSERT INTO faq(question,answer,status,sort_order)VALUES('$q','$a','$s',$so)");$msg='FAQ added.';}
}
$edit=null;if(isset($_GET['edit'])){$edit=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM faq WHERE id=".(int)$_GET['edit']));}
$faqs=mysqli_query($conn,"SELECT * FROM faq ORDER BY sort_order,id");
include '../db/header.php';?>
<div class="topbar"><div><div style="font-size:17px;font-weight:700">FAQ Management</div></div></div>
<div class="content">
<?php if($msg):?><div class="al al-ok">✅ <?=htmlspecialchars($msg)?></div><?php endif;?>
<?php if($err):?><div class="al al-err">❌ <?=htmlspecialchars($err)?></div><?php endif;?>
<div class="two">
<div>
  <div class="tbl-wrap"><div class="tbl-top"><h3>FAQs</h3></div>
  <table><thead><tr><th>#</th><th>Question</th><th>Status</th><th>Actions</th></tr></thead><tbody>
  <?php while($f=mysqli_fetch_assoc($faqs)):?>
  <tr><td class="td-m"><?=$f['sort_order']?:$f['id']?></td><td style="font-weight:600;font-size:13px"><?=htmlspecialchars($f['question'])?></td>
  <td><span class="badge <?=$f['status']==='active'?'bg':'br'?>"><?=ucfirst($f['status'])?></span></td>
  <td><a href="faq.php?edit=<?=$f['id']?>" class="abt">✏️</a><a href="faq.php?delete=<?=$f['id']?>" class="abt del" onclick="return confirm('Delete?')">🗑️</a></td>
  </tr><?php endwhile;?></tbody></table></div>
</div>
<div><div class="card">
  <h3><?=$edit?'✏️ Edit FAQ':'➕ Add FAQ'?></h3>
  <form method="POST">
    <?php if($edit):?><input type="hidden" name="id" value="<?=$edit['id']?>"><?php endif;?>
    <div class="fg"><label>Question *</label><input class="fi" name="question" required value="<?=htmlspecialchars($edit['question']??'')?>"></div>
    <div class="fg"><label>Answer *</label><textarea class="fi" name="answer" rows="5" required><?=htmlspecialchars($edit['answer']??'')?></textarea></div>
    <div class="fr">
      <div class="fg"><label>Status</label><select class="fi" name="status"><option value="active" <?=($edit['status']??'')==='active'?'selected':''?>>Active</option><option value="inactive" <?=($edit['status']??'')==='inactive'?'selected':''?>>Inactive</option></select></div>
      <div class="fg"><label>Sort Order</label><input class="fi" type="number" name="sort_order" value="<?=$edit['sort_order']??0?>"></div>
    </div>
    <div style="display:flex;gap:10px"><button class="btn-save" type="submit"><?=$edit?'Update':'Add'?></button><?php if($edit):?><a href="faq.php" class="btn-cancel">Cancel</a><?php endif;?></div>
  </form>
</div></div>
</div>
</div>
<?php include '../db/footer.php';?>
