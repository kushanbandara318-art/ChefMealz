<?php


header('Content-Type: application/json');
include '../db/connection.php';
$res  = mysqli_query($conn,"SELECT question,answer FROM faq WHERE status='active' ORDER BY sort_order");
$faqs = [];
while($row=mysqli_fetch_assoc($res)) $faqs[]=$row;
echo json_encode(['success'=>true,'faqs'=>$faqs]);
?>
