<?php
// ========== PATH YANG BENAR UNTUK FILE DI FOLDER ADMIN ==========
// Gunakan '../' untuk naik satu folder ke root
include '../config/database.php';
session_start();

// Proteksi: Hanya admin yang boleh akses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Ambil data statistik
$total_pendaftar = $conn->query("SELECT COUNT(*) as total FROM pendaftar")->fetch_assoc()['total'];
$pending_berkas = $conn->query("SELECT COUNT(*) as total FROM pendaftar WHERE status_berkas='pending'")->fetch_assoc()['total'];
$lulus_berkas = $conn->query("SELECT COUNT(*) as total FROM pendaftar WHERE status_berkas='lulus'")->fetch_assoc()['total'];
$diterima = $conn->query("SELECT COUNT(*) as total FROM pendaftar WHERE status_pengumuman='diterima'")->fetch_assoc()['total'];
$sudah_daftar_ulang = $conn->query("SELECT COUNT(*) as total FROM pendaftar WHERE status_daftar_ulang='sudah'")->fetch_assoc()['total'];
$sudah_ospek = $conn->query("SELECT COUNT(*) as total FROM pendaftar WHERE status_ospek='sudah'")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PMB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
            border-radius: 15px;
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .stat-card .card-body {
            padding: 20px;
        }

        .stat-icon {
            font-size: 45px;
            opacity: 0.7;
        }

        /* Welcome Banner */
        .welcome-banner {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            padding: 25px;
            color: white;
            margin-bottom: 25px;
        }

        /* Quick Action Buttons */
        .quick-action {
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
        }

        .quick-action:hover {
            transform: translateY(-3px);
        }

        .quick-action i {
            font-size: 35px;
            margin-bottom: 10px;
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
            <a href="index.php" class="nav-link active">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="seleksi_berkas.php" class="nav-link">
                <i class="fas fa-file-alt"></i> Seleksi Berkas
            </a>
            <a href="pengumuman.php" class="nav-link">
                <i class="fas fa-megaphone"></i> Pengumuman Hasil
            </a>
            <a href="daftar_ulang.php" class="nav-link">
                <i class="fas fa-credit-card"></i> Daftar Ulang
            </a>
            <a href="ospek.php" class="nav-link">
                <i class="fas fa-calendar-alt"></i> OSPEK
            </a>
            <hr style="margin: 20px 15px; border-color: rgba(255,255,255,0.1);">
            <a href="../logout.php" class="nav-link text-danger">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Welcome Banner -->
        <div class="welcome-banner">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-1">
                        <i class="fas fa-hand-wave"></i> Selamat Datang,
                        <?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?>
                    </h3>
                    <p class="mb-0 opacity-75">Kelola penerimaan mahasiswa baru dengan mudah</p>
                </div>
                <div class="text-end">
                    <small>
                        <i class="fas fa-calendar"></i> <?= date('d F Y') ?>
                    </small><br>
                    <small>
                        <i class="fas fa-clock"></i> <?= date('H:i:s') ?>
                    </small>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card stat-card shadow-sm bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Total Pendaftar</h6>
                                <h2 class="mb-0"><?= $total_pendaftar ?></h2>
                            </div>
                            <i class="fas fa-users stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card shadow-sm bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Menunggu Seleksi</h6>
                                <h2 class="mb-0"><?= $pending_berkas ?></h2>
                            </div>
                            <i class="fas fa-hourglass-half stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card shadow-sm bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Lulus Seleksi</h6>
                                <h2 class="mb-0"><?= $lulus_berkas ?></h2>
                            </div>
                            <i class="fas fa-check-circle stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card shadow-sm bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Diterima</h6>
                                <h2 class="mb-0"><?= $diterima ?></h2>
                            </div>
                            <i class="fas fa-trophy stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 2 Statistics -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card stat-card shadow-sm bg-secondary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Daftar Ulang</h6>
                                <h2 class="mb-0"><?= $sudah_daftar_ulang ?></h2>
                            </div>
                            <i class="fas fa-credit-card stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card shadow-sm bg-dark text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Sudah OSPEK</h6>
                                <h2 class="mb-0"><?= $sudah_ospek ?></h2>
                            </div>
                            <i class="fas fa-calendar-check stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card shadow-sm bg-danger text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Proses Aktif</h6>
                                <h2 class="mb-0"><?= $total_pendaftar - $sudah_ospek ?></h2>
                            </div>
                            <i class="fas fa-spinner stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-bolt"></i> Aksi Cepat</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="quick-action bg-warning bg-opacity-10 rounded"
                            onclick="location.href='seleksi_berkas.php'">
                            <i class="fas fa-file-alt text-warning"></i>
                            <h6>Seleksi Berkas</h6>
                            <small class="text-muted"><?= $pending_berkas ?> menunggu</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="quick-action bg-info bg-opacity-10 rounded"
                            onclick="location.href='pengumuman.php'">
                            <i class="fas fa-megaphone text-info"></i>
                            <h6>Pengumuman Hasil</h6>
                            <small class="text-muted">Umumkan kelulusan</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="quick-action bg-success bg-opacity-10 rounded"
                            onclick="location.href='daftar_ulang.php'">
                            <i class="fas fa-credit-card text-success"></i>
                            <h6>Daftar Ulang</h6>
                            <small class="text-muted">Verifikasi pembayaran</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="quick-action bg-secondary bg-opacity-10 rounded"
                            onclick="location.href='ospek.php'">
                            <i class="fas fa-calendar-alt text-secondary"></i>
                            <h6>OSPEK</h6>
                            <small class="text-muted">Kelola peserta OSPEK</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Pendaftar Table -->
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-clock"></i> Pendaftar Terbaru</h5>
                <a href="seleksi_berkas.php" class="btn btn-sm btn-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Tgl Daftar</th>
                                <th>Status Berkas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $recent = $conn->query("SELECT * FROM pendaftar ORDER BY created_at DESC LIMIT 5");
                            $no = 1;
                            while ($row = $recent->fetch_assoc()):
                                $status_badge = match ($row['status_berkas']) {
                                    'lulus' => '<span class="badge bg-success">Lulus</span>',
                                    'tidak_lulus' => '<span class="badge bg-danger">Tidak Lulus</span>',
                                    default => '<span class="badge bg-warning">Pending</span>'
                                };
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                    <td><?= date('d/m/Y', strtotime($row['created_at'])) ?></td>
                                    <td><?= $status_badge ?></td>
                                    <td>
                                        <a href="seleksi_berkas.php?id=<?= $row['id'] ?>"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            <?php if ($conn->affected_rows == 0): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                        Belum ada pendaftar
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Konfirmasi logout
        document.querySelectorAll('.text-danger').forEach(link => {
            link.addEventListener('click', function (e) {
                if (this.getAttribute('href') && this.getAttribute('href').includes('logout')) {
                    if (!confirm('Yakin ingin logout?')) {
                        e.preventDefault();
                    }
                }
            });
        });
    </script>
</body>

</html>