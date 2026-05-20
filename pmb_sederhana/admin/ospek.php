<?php
include '../config/database.php';
session_start();

// Proteksi akses admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Ambil parameter filter
$filter = $_GET['filter'] ?? 'semua';
$search = $_GET['search'] ?? '';

// Query dengan filter
$where = "WHERE status_daftar_ulang = 'sudah'";
if ($filter == 'belum_ospek') {
    $where .= " AND status_ospek = 'belum'";
} elseif ($filter == 'sudah_ospek') {
    $where .= " AND status_ospek = 'sudah'";
}

if (!empty($search)) {
    $search = mysqli_real_escape_string($conn, $search);
    $where .= " AND (nama_lengkap LIKE '%$search%' OR email LIKE '%$search%' OR no_hp LIKE '%$search%')";
}

$sql = "SELECT * FROM pendaftar $where ORDER BY created_at DESC";
$result = $conn->query($sql);

// Statistik
$total_sudah_daftar = $conn->query("SELECT COUNT(*) as total FROM pendaftar WHERE status_daftar_ulang='sudah'")->fetch_assoc()['total'];
$total_belum_ospek = $conn->query("SELECT COUNT(*) as total FROM pendaftar WHERE status_daftar_ulang='sudah' AND status_ospek='belum'")->fetch_assoc()['total'];
$total_sudah_ospek = $conn->query("SELECT COUNT(*) as total FROM pendaftar WHERE status_daftar_ulang='sudah' AND status_ospek='sudah'")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OSPEK - Admin PMB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f0f2f5;
        }

        /* Sidebar Styles */
        .sidebar {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            min-height: 100vh;
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            width: 260px;
            z-index: 100;
        }

        .sidebar .brand {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        .sidebar .brand i {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 20px;
            margin: 5px 15px;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .sidebar .nav-link i {
            width: 25px;
            margin-right: 10px;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 20px;
        }

        /* Stat Cards */
        .stat-card {
            border: none;
            border-radius: 20px;
            transition: all 0.3s;
            cursor: pointer;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .stat-card .card-body {
            padding: 20px;
        }

        .stat-icon {
            font-size: 45px;
            opacity: 0.8;
        }

        /* Filter Buttons */
        .filter-btn {
            border-radius: 50px;
            padding: 8px 20px;
            margin-right: 10px;
            transition: all 0.3s;
        }

        .filter-btn.active {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            color: white;
            border-color: transparent;
        }

        /* Table Styles */
        .table-container {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #f8f9fa;
            border-bottom: none;
            padding: 15px;
            font-weight: 600;
            color: #495057;
        }

        .table tbody tr {
            transition: all 0.3s;
            cursor: pointer;
        }

        .table tbody tr:hover {
            background: #f8f9ff;
            transform: scale(1.01);
        }

        .status-badge {
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-sudah-ospek {
            background: #d4edda;
            color: #155724;
        }

        .status-belum-ospek {
            background: #fff3cd;
            color: #856404;
        }

        /* OSPEK Info Card */
        .ospek-info {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            border-radius: 15px;
            padding: 20px;
            color: white;
            margin-bottom: 20px;
        }

        /* Schedule Card */
        .schedule-card {
            background: white;
            border-radius: 15px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        /* Search Box */
        .search-box {
            border-radius: 50px;
            padding: 10px 20px;
            border: 1px solid #e0e0e0;
            transition: all 0.3s;
            background: white;
        }

        .search-box:focus-within {
            border-color: #ee5a24;
            box-shadow: 0 0 0 3px rgba(238, 90, 36, 0.1);
        }

        .search-box input {
            border: none;
            outline: none;
            padding: 0;
        }

        /* Back to Dashboard Button */
        .back-dashboard {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 12px 25px;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
        }

        .back-dashboard:hover {
            transform: translateX(-5px);
            color: white;
            box-shadow: 0 5px 15px rgba(238, 90, 36, 0.3);
        }

        /* Modal Styles */
        .modal-content {
            border-radius: 20px;
            border: none;
        }

        .modal-header {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            color: white;
            border-radius: 20px 20px 0 0;
        }

        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            animation: fadeIn 0.5s ease;
        }

        /* Certificate Button */
        .cert-btn {
            background: none;
            border: none;
            color: #ee5a24;
            transition: all 0.3s;
        }

        .cert-btn:hover {
            transform: scale(1.1);
            color: #ff6b6b;
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="brand">
            <i class="fas fa-university"></i>
            <h5 class="mb-0">PMB Admin</h5>
            <small>Panel Administrator</small>
        </div>
        <nav>
            <a href="index.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="seleksi_berkas.php" class="nav-link"><i class="fas fa-file-alt"></i> Seleksi Berkas</a>
            <a href="pengumuman.php" class="nav-link"><i class="fas fa-megaphone"></i> Pengumuman Hasil</a>
            <a href="daftar_ulang.php" class="nav-link"><i class="fas fa-credit-card"></i> Daftar Ulang</a>
            <a href="ospek.php" class="nav-link active"><i class="fas fa-calendar-alt"></i> OSPEK</a>
            <hr style="margin: 20px 15px; border-color: rgba(255,255,255,0.1);">
            <a href="../logout.php" class="nav-link text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content fade-in">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">
                    <i class="fas fa-calendar-alt text-danger"></i> OSPEK
                </h2>
                <p class="text-muted mb-0">Pengenalan Kehidupan Kampus bagi Mahasiswa Baru</p>
            </div>
            <div class="text-end">
                <span class="badge bg-danger p-2">
                    <i class="fas fa-calendar"></i> <?= date('d F Y') ?>
                </span>
            </div>
        </div>

        <!-- OSPEK Info Card -->
        <div class="ospek-info">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <i class="fas fa-info-circle fa-2x me-3"></i>
                </div>
                <div class="flex-grow-1">
                    <strong>Informasi OSPEK 2026</strong><br>
                    <small>Tanggal: 15-17 Agustus 2026 | Lokasi: Kampus Pusat | Wajib diikuti semua mahasiswa
                        baru</small>
                </div>
                <div>
                    <button class="btn btn-light btn-sm" onclick="showOspekGuide()">
                        <i class="fas fa-download"></i> Download Panduan
                    </button>
                </div>
            </div>
        </div>

        <!-- Schedule Card -->
        <div class="schedule-card">
            <h6><i class="fas fa-clock text-danger"></i> Jadwal OSPEK</h6>
            <div class="row mt-2">
                <div class="col-md-4">
                    <div class="border-start border-danger border-3 ps-3">
                        <small class="text-muted">Hari 1 (15 Agustus)</small>
                        <div class="fw-bold">08:00 - 16:00</div>
                        <