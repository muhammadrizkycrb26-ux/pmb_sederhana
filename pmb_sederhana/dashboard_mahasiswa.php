<?php
include 'config/database.php';
include 'config/session.php';

if ($_SESSION['role'] != 'mahasiswa') {
    header("Location: login_mahasiswa.php");
    exit();
}

$pendaftar_id = $_SESSION['pendaftar_id'];
$sql = "SELECT * FROM pendaftar WHERE id = $pendaftar_id";
$data = $conn->query($sql)->fetch_assoc();

// Cek notifikasi - menampilkan alert jika status berubah
$notification = '';
$notification_type = '';

// Notifikasi Seleksi Berkas
if ($data['status_berkas'] == 'lulus' && !isset($_SESSION['notif_berkas_lulus'])) {
    $notification = "✅ Selamat! Berkas Anda dinyatakan LULUS seleksi administrasi.";
    $notification_type = 'success';
    $_SESSION['notif_berkas_lulus'] = true;
} elseif ($data['status_berkas'] == 'tidak_lulus' && !isset($_SESSION['notif_berkas_tidak'])) {
    $notification = "❌ Mohon maaf, berkas Anda TIDAK LULUS seleksi administrasi.";
    $notification_type = 'danger';
    $_SESSION['notif_berkas_tidak'] = true;
}

// Notifikasi Pengumuman Akhir
if ($data['status_pengumuman'] == 'diterima' && !isset($_SESSION['notif_diterima'])) {
    $notification = "🎉 SELAMAT! Anda DITERIMA sebagai mahasiswa baru. Silakan lakukan daftar ulang.";
    $notification_type = 'success';
    $_SESSION['notif_diterima'] = true;
} elseif ($data['status_pengumuman'] == 'ditolak' && !isset($_SESSION['notif_ditolak'])) {
    $notification = "😞 Mohon maaf, Anda TIDAK DITERIMA. Tetap semangat dan coba lagi tahun depan.";
    $notification_type = 'danger';
    $_SESSION['notif_ditolak'] = true;
}

// Notifikasi Daftar Ulang
if ($data['status_daftar_ulang'] == 'sudah' && !isset($_SESSION['notif_daftar_ulang'])) {
    $notification = "✅ Daftar ulang berhasil! Silakan ikuti kegiatan OSPEK.";
    $notification_type = 'info';
    $_SESSION['notif_daftar_ulang'] = true;
}

// Notifikasi OSPEK
if ($data['status_ospek'] == 'sudah' && !isset($_SESSION['notif_ospek'])) {
    $notification = "🎊 Selamat! Anda telah menyelesaikan seluruh proses penerimaan mahasiswa baru.";
    $notification_type = 'success';
    $_SESSION['notif_ospek'] = true;
}

// Fungsi untuk mendapatkan badge status
function getStatusBadge($status, $type)
{
    $badges = [
        'pending' => '<span class="badge bg-warning text-dark">⏳ Menunggu</span>',
        'lulus' => '<span class="badge bg-success">✅ Lulus</span>',
        'tidak_lulus' => '<span class="badge bg-danger">❌ Tidak Lulus</span>',
        'belum' => '<span class="badge bg-secondary">⏳ Belum</span>',
        'diterima' => '<span class="badge bg-success">🎉 Diterima</span>',
        'ditolak' => '<span class="badge bg-danger">😞 Ditolak</span>',
        'sudah' => '<span class="badge bg-success">✅ Sudah</span>'
    ];
    return $badges[$status] ?? '<span class="badge bg-secondary">-</span>';
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa - PMB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: white;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 20px;
            border-radius: 10px;
            margin: 5px 0;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .card-stats {
            border: none;
            border-radius: 15px;
            transition: transform 0.3s;
        }

        .card-stats:hover {
            transform: translateY(-5px);
        }

        .progress-step {
            position: relative;
            display: flex;
            justify-content: space-between;
            margin: 40px 0;
        }

        .step {
            text-align: center;
            flex: 1;
            position: relative;
        }

        .step-circle {
            width: 40px;
            height: 40px;
            background: #e0e0e0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-weight: bold;
            color: #666;
        }

        .step.completed .step-circle {
            background: #28a745;
            color: white;
        }

        .step.active .step-circle {
            background: #007bff;
            color: white;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.3);
        }

        .step-line {
            position: absolute;
            top: 20px;
            left: 50%;
            width: 100%;
            height: 2px;
            background: #e0e0e0;
            z-index: 0;
        }

        .step:last-child .step-line {
            display: none;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0 sidebar">
                <div class="text-center py-4">
                    <i class="fas fa-user-graduate fa-3x"></i>
                    <h5 class="mt-2"><?= htmlspecialchars($_SESSION['nama']) ?></h5>
                    <small>Mahasiswa Baru</small>
                </div>
                <nav class="nav flex-column px-3">
                    <a href="#" class="nav-link active">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <a href="#" class="nav-link">
                        <i class="fas fa-user"></i> Profil Saya
                    </a>
                    <a href="#" class="nav-link">
                        <i class="fas fa-file-alt"></i> Status Pendaftaran
                    </a>
                    <a href="logout.php" class="nav-link">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 p-4">
                <!-- Notifikasi -->
                <?php if ($notification): ?>
                    <div class="alert alert-<?= $notification_type ?> alert-dismissible fade show shadow-sm" role="alert">
                        <i class="fas fa-bell"></i> <?= $notification ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Welcome Banner -->
                <div class="card card-stats shadow-sm mb-4 bg-primary text-white">
                    <div class="card-body">
                        <h3><i class="fas fa-hand-wave"></i> Halo, <?= htmlspecialchars($_SESSION['nama']) ?>!</h3>
                        <p class="mb-0">Selamat datang di dashboard Penerimaan Mahasiswa Baru. Pantau status pendaftaran
                            Anda di sini.</p>
                    </div>
                </div>

                <!-- Progress Steps -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5><i class="fas fa-chart-line"></i> Progres Pendaftaran</h5>
                        <div class="progress-step">
                            <?php
                            $steps = [
                                ['name' => 'Pendaftaran', 'status' => $data['dokumen_path'] ? 'completed' : 'active'],
                                ['name' => 'Seleksi Berkas', 'status' => $data['status_berkas'] == 'lulus' ? 'completed' : ($data['status_berkas'] == 'pending' ? 'active' : 'pending')],
                                ['name' => 'Pengumuman', 'status' => $data['status_pengumuman'] == 'diterima' ? 'completed' : ($data['status_pengumuman'] == 'belum' ? 'active' : 'pending')],
                                ['name' => 'Daftar Ulang', 'status' => $data['status_daftar_ulang'] == 'sudah' ? 'completed' : 'pending'],
                                ['name' => 'OSPEK', 'status' => $data['status_ospek'] == 'sudah' ? 'completed' : 'pending']
                            ];
                            foreach ($steps as $i => $step):
                                ?>
                                <div class="step <?= $step['status'] ?>">
                                    <div class="step-line"></div>
                                    <div class="step-circle">
                                        <?php if ($step['status'] == 'completed'): ?>
                                            <i class="fas fa-check"></i>
                                        <?php else: ?>
                                            <?= $i + 1 ?>
                                        <?php endif; ?>
                                    </div>
                                    <div class="step-label">
                                        <strong><?= $step['name'] ?></strong>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Status Cards -->
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card card-stats shadow-sm h-100">
                            <div class="card-body">
                                <h5><i class="fas fa-file-alt text-primary"></i> Status Seleksi Berkas</h5>
                                <hr>
                                <p class="mb-2">Status: <?= getStatusBadge($data['status_berkas'], 'berkas') ?></p>
                                <?php if ($data['status_berkas'] == 'lulus'): ?>
                                    <div class="alert alert-success mt-3 small">
                                        <i class="fas fa-check-circle"></i> Berkas Anda dinyatakan lengkap dan memenuhi
                                        syarat.
                                    </div>
                                <?php elseif ($data['status_berkas'] == 'tidak_lulus'): ?>
                                    <div class="alert alert-danger mt-3 small">
                                        <i class="fas fa-exclamation-circle"></i> Maaf, berkas Anda tidak memenuhi kriteria.
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-warning mt-3 small">
                                        <i class="fas fa-clock"></i> Berkas sedang dalam proses seleksi oleh tim admisi.
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card card-stats shadow-sm h-100">
                            <div class="card-body">
                                <h5><i class="fas fa-megaphone text-success"></i> Hasil Akhir</h5>
                                <hr>
                                <p class="mb-2">Status: <?= getStatusBadge($data['status_pengumuman'], 'pengumuman') ?>
                                </p>
                                <?php if ($data['status_pengumuman'] == 'diterima'): ?>
                                    <div class="alert alert-success mt-3 small">
                                        <i class="fas fa-trophy"></i> SELAMAT! Anda diterima. Silakan lakukan daftar ulang.
                                    </div>
                                <?php elseif ($data['status_pengumuman'] == 'ditolak'): ?>
                                    <div class="alert alert-danger mt-3 small">
                                        <i class="fas fa-frown"></i> Mohon maaf, Anda tidak diterima tahun ini.
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-info mt-3 small">
                                        <i class="fas fa-hourglass-half"></i> Pengumuman akan segera dirilis.
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card card-stats shadow-sm h-100">
                            <div class="card-body">
                                <h5><i class="fas fa-credit-card text-warning"></i> Daftar Ulang & Pembayaran</h5>
                                <hr>
                                <p class="mb-2">Status:
                                    <?= getStatusBadge($data['status_daftar_ulang'], 'daftar_ulang') ?>
                                </p>
                                <?php if ($data['status_pengumuman'] == 'diterima' && $data['status_daftar_ulang'] == 'belum'): ?>
                                    <a href="#" class="btn btn-warning btn-sm mt-2">Lakukan Daftar Ulang</a>
                                <?php elseif ($data['status_daftar_ulang'] == 'sudah'): ?>
                                    <div class="alert alert-success mt-3 small">
                                        <i class="fas fa-check-circle"></i> Daftar ulang telah selesai.
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card card-stats shadow-sm h-100">
                            <div class="card-body">
                                <h5><i class="fas fa-calendar-alt text-info"></i> OSPEK</h5>
                                <hr>
                                <p class="mb-2">Status: <?= getStatusBadge($data['status_ospek'], 'ospek') ?></p>
                                <?php if ($data['status_ospek'] == 'belum' && $data['status_daftar_ulang'] == 'sudah'): ?>
                                    <div class="alert alert-info mt-3 small">
                                        <i class="fas fa-info-circle"></i> Jadwal OSPEK akan diinformasikan lebih lanjut.
                                    </div>
                                <?php elseif ($data['status_ospek'] == 'sudah'): ?>
                                    <div class="alert alert-success mt-3 small">
                                        <i class="fas fa-check-circle"></i> Anda telah menyelesaikan OSPEK. Selamat!
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>