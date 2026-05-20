<?php
include '../config/database.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$reset = isset($_GET['reset']) ? $_GET['reset'] : 0;

if ($reset == 1) {
    $conn->query("UPDATE pendaftar SET status_daftar_ulang='belum' WHERE id=$id");
} else {
    $conn->query("UPDATE pendaftar SET status_daftar_ulang='sudah', updated_at=NOW() WHERE id=$id");
}

header("Location: daftar_ulang.php");
exit();
?>