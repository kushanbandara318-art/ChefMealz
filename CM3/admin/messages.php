<?php
session_start();include '../db/session.php';include '../db/connection.php';
$pageTitle='Messages';$msg='';
if(isset($_GET['id'])&&isset($_GET['status'])){$id=(int)$_GET['id'];$s=mysqli_real_escape_string($conn,$_GET['status']);mysqli_query($conn,"UPDATE contact_messages SET status='$s' WHERE id=$id");$msg='Updated.';}
if(isset($_GET['delete'])){mysqli_query($conn,"DELETE FROM contact_messages WHERE id=".(int)$_GET['delete']);$msg='Deleted.';}
$msgs=mysqli_query($conn,"SELECT * FROM contact_messages ORDER BY created_at DESC");
include '../db/header.php';?>
<div class="topbar"><div><div style="font-size:17px;font-weight:700">Contact Messages</div></div></div>
<div class="content">
<?php if($msg):?><div class="al al-ok">✅ <?=$msg?></div><?php endif;?>
<div class="tbl-wrap"><div class="tbl-top"><h3>All Messages</h3></div>
<table><thead><tr><th>#</th><th>Name</th><th>Email</th><th>Subject</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php $sm=['unread'=>'bo','read'=>'bb','resolved'=>'bg'];while($m=mysqli_fetch_assoc($msgs)):?>
<tr><td class="td-m"><?=$m['id']?></td><td class="td-b"><?=htmlspecialchars($m['name'])?></td>
<td style="font-size:12px"><?=htmlspecialchars($m['email'])?></td><td><?=htmlspecialchars($m['subject'])?></td>
<td style="font-size:12px;color:var(--muted)"><?=date('d M Y',strtotime($m['created_at']))?></td>
<td><span class="badge <?=$sm[$m['status']]?>"><?=ucfirst($m['status'])?></span></td>
<td>
  <a href="messages.php?id=<?=$m['id']?>&status=read" class="abt">Read</a>
  <a href="messages.php?id=<?=$m['id']?>&status=resolved" class="abt">Resolve</a>
  <a href="messages.php?delete=<?=$m['id']?>" class="abt del" onclick="return confirm('Delete?')">🗑️</a>
</td></tr>
<?php endwhile;?></tbody></table></div></div>
<?php include '../db/footer.php';?>
