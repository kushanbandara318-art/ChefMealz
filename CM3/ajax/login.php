<?php


header('Content-Type: application/json');
session_start();
include '../db/connection.php';

$email    = mysqli_real_escape_string($conn, trim($_POST['email']    ?? ''));
$password = $_POST['password'] ?? '';

$res  = mysqli_query($conn,"SELECT * FROM users WHERE email='$email' AND status='active' LIMIT 1");
$user = mysqli_fetch_assoc($res);

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id']   = $user['id'];
    $_SESSION['user_name'] = $user['full_name'];
    $_SESSION['user_email']= $user['email'];
    $_SESSION['user_role'] = $user['role'];
    $redirect = $user['role']==='admin' ? 'admin/dashboard.php' : 'Profile.html';
    echo json_encode(['success'=>true,'redirect'=>$redirect,'name'=>$user['full_name'],'id'=>$user['id'],'email'=>$user['email']]);
} else {
    echo json_encode(['success'=>false,'message'=>'Invalid email or password.']);
}
?>
