<?php


header('Content-Type: application/json');
include '../db/connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success'=>false,'message'=>'Invalid request']);
    exit;
}

$name    = mysqli_real_escape_string($conn, trim($_POST['name']    ?? ''));
$email   = mysqli_real_escape_string($conn, trim($_POST['email']   ?? ''));
$phone   = mysqli_real_escape_string($conn, trim($_POST['phone']   ?? ''));
$subject = mysqli_real_escape_string($conn, trim($_POST['subject'] ?? ''));
$message = mysqli_real_escape_string($conn, trim($_POST['message'] ?? ''));

if (empty($name)||empty($email)||empty($message)) {
    echo json_encode(['success'=>false,'message'=>'Name, email and message are required.']);
    exit;
}

mysqli_query($conn,"INSERT INTO contact_messages (name,email,phone,subject,message)
    VALUES ('$name','$email','$phone','$subject','$message')");
echo json_encode(['success'=>true,'message'=>'Message sent! We will reply within 24 hours.']);
?>
