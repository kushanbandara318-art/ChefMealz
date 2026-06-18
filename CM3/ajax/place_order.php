<?php


header('Content-Type: application/json');
session_start();
include '../db/connection.php';

$user_id        = $_SESSION['user_id'] ?? (int)($_POST['user_id'] ?? 0);
$total          = (float)($_POST['total']         ?? 0);
$address        = mysqli_real_escape_string($conn, trim($_POST['address']        ?? ''));
$payment_method = mysqli_real_escape_string($conn, trim($_POST['payment_method'] ?? 'cash'));
$promo_code     = mysqli_real_escape_string($conn, trim($_POST['promo_code']     ?? ''));
$discount       = (float)($_POST['discount']      ?? 0);
$items          = json_decode($_POST['items']      ?? '[]', true);

if (empty($items)) {
    echo json_encode(['success'=>false,'message'=>'Cart is empty.']);
    exit;
}


$order_code = 'CF' . strtoupper(substr(md5(uniqid()), 0, 6));


$sql = "INSERT INTO orders (order_code, user_id, total, status, address, payment_method, promo_code, discount)
        VALUES ('$order_code', " . ($user_id ?: 'NULL') . ", $total, 'pending', '$address', '$payment_method', '$promo_code', $discount)";

if (!mysqli_query($conn, $sql)) {
    echo json_encode(['success'=>false,'message'=>'Order failed: '.mysqli_error($conn)]);
    exit;
}

$order_id = mysqli_insert_id($conn);


foreach ($items as $item) {
    $name  = mysqli_real_escape_string($conn, $item['name']  ?? '');
    $price = (float)($item['price'] ?? 0);
    $qty   = (int)($item['qty']     ?? 1);

    
    $prod  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM products WHERE name='$name' LIMIT 1"));
    $prod_id = $prod ? $prod['id'] : 'NULL';

    mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, qty, price)
                         VALUES ($order_id, $prod_id, $qty, $price)");
}

echo json_encode([
    'success'    => true,
    'message'    => 'Order placed successfully!',
    'order_code' => $order_code,
    'order_id'   => $order_id
]);
?>
