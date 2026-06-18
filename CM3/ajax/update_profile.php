<?php
header('Content-Type: application/json');
session_start();
include '../db/connection.php';

$user_id = $_SESSION['user_id'] ?? (int)($_POST['user_id'] ?? 0);
$name    = mysqli_real_escape_string($conn, trim($_POST['full_name'] ?? ''));
$phone   = mysqli_real_escape_string($conn, trim($_POST['phone']     ?? ''));
$address = mysqli_real_escape_string($conn, trim($_POST['address']   ?? ''));

if (!$user_id || empty($name)) {
    echo json_encode(['success'=>false,'message'=>'Not logged in or invalid data.']); exit;
}

$sql = "UPDATE users SET full_name='$name', phone='$phone', address='$address' WHERE id=$user_id AND role='customer'";
if (!empty($_POST['password'])) {
    $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $sql  = "UPDATE users SET full_name='$name', phone='$phone', address='$address', password='$hash' WHERE id=$user_id AND role='customer'";
}
mysqli_query($conn, $sql);
$_SESSION['user_name'] = $name;
echo json_encode(['success'=>true, 'message'=>'Profile updated successfully.']);
?>
