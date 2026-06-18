<?php


header('Content-Type: application/json');
session_start();
include '../db/connection.php';

$name     = mysqli_real_escape_string($conn, trim($_POST['full_name'] ?? ''));
$email    = mysqli_real_escape_string($conn, trim($_POST['email']     ?? ''));
$phone    = mysqli_real_escape_string($conn, trim($_POST['phone']     ?? ''));
$password = $_POST['password'] ?? '';
$address  = mysqli_real_escape_string($conn, trim($_POST['address']   ?? ''));

if (empty($name)||empty($email)||empty($password)) {
    echo json_encode(['success'=>false,'message'=>'All required fields must be filled.']); exit;
}
if (!filter_var($email,FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success'=>false,'message'=>'Invalid email address.']); exit;
}
if (strlen($password)<6) {
    echo json_encode(['success'=>false,'message'=>'Password must be at least 6 characters.']); exit;
}

$chk = mysqli_fetch_row(mysqli_query($conn,"SELECT id FROM users WHERE email='$email'"));
if ($chk) { echo json_encode(['success'=>false,'message'=>'Email already registered.']); exit; }

$hash = password_hash($password, PASSWORD_DEFAULT);
mysqli_query($conn,"INSERT INTO users (full_name,email,phone,password,address) VALUES ('$name','$email','$phone','$hash','$address')");
$id = mysqli_insert_id($conn);

$_SESSION['user_id']   = $id;
$_SESSION['user_name'] = $name;
$_SESSION['user_email']= $email;

echo json_encode(['success'=>true,'message'=>'Registration successful! Welcome to ChefMealz.','id'=>$id,'name'=>$name,'email'=>$email]);
?>
