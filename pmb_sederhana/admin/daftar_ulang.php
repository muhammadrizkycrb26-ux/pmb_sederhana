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
$where = "WHERE status_pengumuman = 'diterima'";
if ($filter == 'belum_daftar') {
    $where .= " AND status_daftar_ulang = 'belum'";
} elseif ($filter == 'sudah_daftar') {
    $where .= " AND status_daftar_ulang = 'sudah'";
}

if (!empty($search)) {
    $search = mysqli_real_escape_string($conn, $search);
    $where .= " AND (nama_lengkap LIKE '%$search%' OR email LIKE '%$search%' OR no_hp LIKE '%$search%')";
}

$sql = "SELECT * FROM pendaftar $where ORDER BY created_at DESC";
$result = $conn->query($sql);

// Statistik
$total_diterima = $conn->query("SELECT COUNT(*) as total FROM pendaftar WHERE status_pengumuman='diterima'")->fetch_assoc()['total'];
$total_belum_daftar = $conn->query("SELECT COUNT(*) as total FROM pendaftar WHERE status_pengumuman='diterima' AND status_daftar_ulang='belum'")->fetch_assoc()['total'];
$total_sudah_daftar = $conn->query("SELECT COUNT(*) as total FROM pendaftar WHERE status_pengumuman='diterima' AND status_daftar_ulang='sudah'")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Ulang & Pembayaran - Admin PMB</title>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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

        .status-sudah {
            background: #d4edda;
            color: #155724;
        }

        .status-belum {
            background: #fff3cd;
            color: #856404;
        }

        .status-diterima {
            background: #cfe2ff;
            color: #084298;
        }

        /* Payment Info Card */
        .payment-info {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border-radius: 15px;
            padding: 20px;
            color: white;
            margin-bottom: 20px;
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
            border-color: #28a745;
            box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.1);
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
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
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
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }

        /* Modal Styles */
        .modal-content {
            border-radius: 20px;
            border: none;
        }

        .modal-header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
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
            <a href="daftar_ulang.php" class="nav-link active"><i class="fas fa-credit-card"></i> Daftar Ulang</a>
            <a href="ospek.php" class="nav-link"><i class="fas fa-calendar-alt"></i> OSPEK</a>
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
                    <i class="fas fa-credit-card text-success"></i> Daftar Ulang & Pembayaran
                </h2>
                <p class="text-muted mb-0">Kelola verifikasi daftar ulang dan pembayaran mahasiswa</p>
            </div>
            <div class="text-end">
                <span class="badge bg-success p-2">
                    <i class="fas fa-calendar"></i> <?= date('d F Y') ?>
                </span>
            </div>
        </div>

        <!-- Payment Info Card -->
        <div class="payment-info">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <i class="fas fa-info-circle fa-2x me-3"></i>
                </div>
                <div class="flex-grow-1">
                    <strong>Informasi Biaya Kuliah</strong><br>
                    <small>UKT Semester 1: Rp 2.500.000 | Biaya OSPEK: Rp 500.000 | Total: Rp 3.000.000</small>
                </div>
                <div>
                    <button class="btn btn-light btn-sm" onclick="showPaymentGuide()">
                        <i class="fas fa-book"></i> Panduan Pembayaran
                    </button>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card stat-card shadow-sm" onclick="filterData('semua')">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Total Diterima</h6>
                                <h2 class="mb-0 text-primary"><?= $total_diterima ?></h2>
                            </div>
                            <i class="fas fa-trophy stat-icon text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card shadow-sm" style="border-left: 4px solid #ffc107;"
                    onclick="filterData('belum_daftar')">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Belum Daftar Ulang</h6>
                                <h2 class="mb-0 text-warning"><?= $total_belum_daftar ?></h2>
                            </div>
                            <i class="fas fa-clock stat-icon text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card shadow-sm" style="border-left: 4px solid #28a745;"
                    onclick="filterData('sudah_daftar')">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Sudah Daftar Ulang</h6>
                                <h2 class="mb-0 text-success"><?= $total_sudah_daftar ?></h2>
                            </div>
                            <i class="fas fa-check-circle stat-icon text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter & Search -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div class="btn-group">
                <a href="?filter=semua"
                    class="btn filter-btn <?= $filter == 'semua' ? 'active btn-success' : 'btn-outline-secondary' ?>">
                    <i class="fas fa-list"></i> Semua
                </a>
                <a href="?filter=belum_daftar"
                    class="btn filter-btn <?= $filter == 'belum_daftar' ? 'active btn-success' : 'btn-outline-secondary' ?>">
                    <i class="fas fa-hourglass-half"></i> Belum Daftar Ulang
                </a>
                <a href="?filter=sudah_daftar"
                    class="btn filter-btn <?= $filter == 'sudah_daftar' ? 'active btn-success' : 'btn-outline-secondary' ?>">
                    <i class="fas fa-check-circle"></i> Sudah Daftar Ulang
                </a>
            </div>
            <form method="GET" class="d-flex">
                <input type="hidden" name="filter" value="<?= $filter ?>">
                <div class="search-box d-flex align-items-center">
                    <i class="fas fa-search text-muted me-2"></i>
                    <input type="text" name="search" class="form-control border-0" placeholder="Cari nama, email..."
                        value="<?= htmlspecialchars($search) ?>">
                    <button type="submit" class="btn btn-link text-success">Cari</button>
                </div>
            </form>
        </div>

        <!-- Table Data -->
        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th><i class="fas fa-user"></i> Nama Lengkap</th>
                            <th><i class="fas fa-envelope"></i> Email</th>
                            <th><i class="fas fa-phone"></i> No HP</th>
                            <th><i class="fas fa-tag"></i> Status</th>
                            <th><i class="fas fa-calendar"></i> Tgl Daftar Ulang</th>
                            <th><i class="fas fa-cogs"></i> Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0):
                            $no = 1;
                            while ($row = $result->fetch_assoc()):
                                $status_class = $row['status_daftar_ulang'] == 'sudah' ? 'status-sudah' : 'status-belum';
                                $status_text = $row['status_daftar_ulang'] == 'sudah' ? '✅ Sudah Daftar Ulang' : '⏳ Belum Daftar Ulang';
                                ?>
                                <tr
                                    onclick="showDetail(<?= $row['id'] ?>, '<?= htmlspecialchars($row['nama_lengkap']) ?>', '<?= htmlspecialchars($row['email']) ?>', '<?= htmlspecialchars($row['no_hp']) ?>', '<?= addslashes($row['alamat']) ?>', '<?= $row['status_daftar_ulang'] ?>', '<?= $row['created_at'] ?>')">
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                    <td><?= htmlspecialchars($row['no_hp']) ?></td>
                                    <td><span class="status-badge <?= $status_class ?>"><?= $status_text ?></span></td>
                                    <td>
                                        <?= $row['status_daftar_ulang'] == 'sudah' ? date('d/m/Y', strtotime($row['updated_at'] ?? $row['created_at'])) : '-' ?>
                                    </td>
                                    <td onclick="event.stopPropagation()">
                                        <?php if ($row['status_daftar_ulang'] == 'belum'): ?>
                                            <a href="proses_daftar_ulang.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-success"
                                                onclick="return confirm('Konfirmasi daftar ulang untuk <?= htmlspecialchars($row['nama_lengkap']) ?>?')">
                                                <i class="fas fa-check"></i> Konfirmasi Daftar Ulang
                                            </a>
                                        <?php else: ?>
                                            <a href="proses_daftar_ulang.php?id=<?= $row['id'] ?>&reset=1"
                                                class="btn btn-sm btn-warning"
                                                onclick="return confirm('Reset status daftar ulang?')">
                                                <i class="fas fa-undo"></i> Reset
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                    <h5 class="text-muted">Tidak ada data pendaftar yang diterima</h5>
                                    <p class="text-muted">Silakan lakukan pengumuman hasil terlebih dahulu</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Back to Dashboard Button -->
        <div class="text-center mt-5 pt-3">
            <a href="index.php" class="back-dashboard">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Dashboard
                <i class="fas fa-tachometer-alt ms-2"></i>
            </a>
        </div>

        <!-- Footer -->
        <footer class="text-center text-muted mt-4 pt-3 small">
            <hr>
            <i class="fas fa-shield-alt"></i> Panel Administrator PMB | © <?= date('Y') ?> Penerimaan Mahasiswa Baru
        </footer>
    </div>

    <!-- Modal Detail -->
    <div class="modal fade" id="detailModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-user-circle"></i> Detail Pendaftar</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row" id="modalContent"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times"></i>
                        Tutup</button>
                    <div id="modalActions"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function filterData(status) { window.location.href = `?filter=${status}`; }

        function showPaymentGuide() {
            alert('Informasi Pembayaran:\n\nBank Mandiri: 123-456-7890 a.n Yayasan Pendidikan\nBank BCA: 987-654-3210 a.n Yayasan Pendidikan\n\nKonfirmasi pembayaran ke WA: 081234567890');
        }

        function showDetail(id, nama, email, no_hp, alamat, status, created_at) {
            const statusBadge = status == 'sudah'
                ? '<span class="badge bg-success">✅ Sudah Daftar Ulang</span>'
                : '<span class="badge bg-warning">⏳ Belum Daftar Ulang</span>';

            const modalContent = `
                <div class="col-md-6">
                    <div class="mb-3"><label class="text-muted small">Nama Lengkap</label><div class="fw-bold">${nama}</div></div>
                    <div class="mb-3"><label class="text-muted small">Email</label><div class="fw-bold">${email}</div></div>
                    <div class="mb-3"><label class="text-muted small">Nomor HP</label><div class="fw-bold">${no_hp}</div></div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3"><label class="text-muted small">Tanggal Daftar</label><div class="fw-bold">${new Date(created_at).toLocaleDateString('id-ID')}</div></div>
                    <div class="mb-3"><label class="text-muted small">Status Daftar Ulang</label><div class="fw-bold">${statusBadge}</div></div>
                </div>
                <div class="col-12"><div class="mb-3"><label class="text-muted small">Alamat</label><div class="fw-bold">${alamat}</div></div></div>
            `;

            let modalActions = '';
            if (status == 'belum') {
                modalActions = `<a href="proses_daftar_ulang.php?id=${id}" class="btn btn-success" onclick="return confirm('Konfirmasi daftar ulang?')"><i class="fas fa-check"></i> Konfirmasi Daftar Ulang</a>`;
            } else {
                modalActions = `<a href="proses_daftar_ulang.php?id=${id}&reset=1" class="btn btn-warning" onclick="return confirm('Reset status daftar ulang?')"><i class="fas fa-undo"></i> Reset</a>`;
            }

            document.getElementById('modalContent').innerHTML = modalContent;
            document.getElementById('modalActions').innerHTML = modalActions;
            new bootstrap.Modal(document.getElementById('detailModal')).show();
        }
    </script>
</body>

</html>