<?php
include '../config/database.php';
session_start();

$id = $_GET['id'];
$pengumuman = $_GET['pengumuman'];

// Update status
$conn->query("UPDATE pendaftar SET status_pengumuman='$pengumuman' WHERE id=$id");

// Set notifikasi untuk mahasiswa (bisa pakai tabel notifikasi atau session)
// Cara simple: buat session flag untuk mahasiswa tersebut
$sql = "SELECT email FROM pendaftar WHERE id=$id";
$result = $conn->query($sql);
$email = $result->fetch_assoc()['email'];

// Simpan notifikasi di session (opsional: simpan di database)
// Atau kirim email (pakai PHPMailer)

header("Location: pengumuman.php");
?>