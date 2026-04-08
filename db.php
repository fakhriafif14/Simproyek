<?php
session_start();

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'simproyek';

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8');
?>