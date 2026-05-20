<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'pmb_sederhana';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>