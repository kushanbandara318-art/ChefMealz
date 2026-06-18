<?php
header('Content-Type: application/json');
session_start();
include '../db/connection.php';


$user_id = $_SESSION['user_id'] ?? (int)($_GET['user_id'] ?? 0);

if (!$user_id) {
    echo json_encode(['success'=>false,'message'=>'Not logged in','orders'=>[]]);
    exit;
}

$sql = "SELECT o.id, o.order_code, o.total, o.status, o.created_at,
               GROUP_CONCAT(CONCAT(p.name,' x',oi.qty) SEPARATOR ', ') as items
        FROM orders o
        LEFT JOIN order_items oi ON oi.order_id=o.id
        LEFT JOIN products p ON p.id=oi.product_id
        WHERE o.user_id=$user_id
        GROUP BY o.id ORDER BY o.created_at DESC";

$res = mysqli_query($conn, $sql);
$orders = [];
while ($row = mysqli_fetch_assoc($res)) $orders[] = $row;


$u = mysqli_fetch_assoc(mysqli_query($conn,"SELECT id,full_name,email FROM users WHERE id=$user_id"));

echo json_encode(['success'=>true,'orders'=>$orders,'user_id'=>$user_id,'user'=>$u]);
?>
