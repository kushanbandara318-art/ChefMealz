<?php
$conn = mysqli_connect('localhost', 'root', '', 'chefmealz_db');
if (!$conn) {
    die('Database Error: ' . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8');
?>
