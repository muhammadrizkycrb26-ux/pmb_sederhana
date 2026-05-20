<?php
include '../config/database.php';
$id = $_GET['id'];
$status = $_GET['status'];
$conn->query("UPDATE pendaftar SET status_berkas='$status' WHERE id=$id");
header("Location: seleksi_berkas.php");
?>