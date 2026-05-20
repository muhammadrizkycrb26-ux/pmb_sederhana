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

// Query dengan filter status pengumuman
$where = "";
if ($filter == 'diterima') {
    $where = "WHERE status_pengumuman = 'diterima'";
} elseif ($filter == 'ditolak') {
    $where = "WHERE status_pengumuman = 'ditolak'";
} elseif ($filter == 'belum') {
    $where = "WHERE status_pengumuman = 'belum'";
} elseif ($filter == 'lulus_berkas') {
    $where = "WHERE status_berkas = 'lulus' AND status_pengumuman = 'belum'";
}

if (!empty($search)) {
    $search = mysqli_real_escape_string($conn, $search);
    $where .= (empty($where) ? "WHERE" : "AND") . " (nama_lengkap LIKE '%$search%' OR email LIKE '%$search%' OR no_hp LIKE '%$search%')";
}

$sql = "SELECT * FROM pendaftar $where ORDER BY created_at DESC";
$result = $conn->query($sql);

// Statistik
$total_semua = $conn->query("SELECT COUNT(*) as total FROM pendaftar")->fetch_assoc()['total'];
$total_diterima = $conn->query("SELECT COUNT(*) as total FROM pendaftar WHERE status_pengumuman='diterima'")->fetch_assoc()['total'];
$total_ditolak = $conn->query("SELECT COUNT(*) as total FROM pendaftar WHERE status_pengumuman='ditolak'")->fetch_assoc()['total'];
$total_belum = $conn->query("SELECT COUNT(*) as total FROM pendaftar WHERE status_pengumuman='belum'")->fetch_assoc()['total'];
$total_lulus_berkas = $conn->query("SELECT COUNT(*) as total FROM pendaftar WHERE status_berkas='lulus' AND status_pengumuman='belum'")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman Hasil - Admin PMB</title>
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
            transition: all 0.3s;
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

        .status-diterima {
            background: #d4edda;
            color: #155724;
        }

        .status-ditolak {
            background: #f8d7da;
            color: #721c24;
        }

        .status-belum {
            background: #fff3cd;
            color: #856404;
        }

        /* Modal Styles */
        .modal-content {
            border-radius: 20px;
            border: none;
        }

        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 20px 20px 0 0;
        }

        .btn-action {
            border-radius: 10px;
            padding: 8px 16px;
            font-weight: 500;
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
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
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

        /* Info Box */
        .info-box {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdef5 100%);
            border-radius: 15px;
            padding: 15px 20px;
            margin-bottom: 20px;
        }

        /* Bulk Action */
        .bulk-action {
            background: white;
            border-radius: 15px;
            padding: 15px 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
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
            <a href="index.php" class="nav-link">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="seleksi_berkas.php" class="nav-link">
                <i class="fas fa-file-alt"></i> Seleksi Berkas
            </a>
            <a href="pengumuman.php" class="nav-link active">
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
    <div class="main-content fade-in">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">
                    <i class="fas fa-megaphone text-success"></i> Pengumuman Hasil Seleksi
                </h2>
                <p class="text-muted mb-0">Umumkan hasil kelulusan kepada peserta</p>
            </div>
            <div class="text-end">
                <span class="badge bg-success p-2">
                    <i class="fas fa-calendar"></i> <?= date('d F Y') ?>
                </span>
            </div>
        </div>

        <!-- Info Box -->
        <div class="info-box">
            <div class="d-flex align-items-center">
                <i class="fas fa-info-circle fa-2x text-primary me-3"></i>
                <div>
                    <strong>Informasi Pengumuman</strong><br>
                    <small class="text-muted">Hanya peserta dengan status berkas <strong>"Lulus"</strong> yang dapat
                        diumumkan sebagai Diterima atau Ditolak. Pastikan seleksi berkas telah selesai sebelum
                        mengumumkan hasil.</small>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-2">
                <div class="card stat-card shadow-sm" onclick="filterData('semua')">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Total</h6>
                                <h2 class="mb-0"><?= $total_semua ?></h2>
                            </div>
                            <i class="fas fa-users stat-icon text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stat-card shadow-sm" style="border-left: 4px solid #28a745;"
                    onclick="filterData('diterima')">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Diterima</h6>
                                <h2 class="mb-0 text-success"><?= $total_diterima ?></h2>
                            </div>
                            <i class="fas fa-check-circle stat-icon text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stat-card shadow-sm" style="border-left: 4px solid #dc3545;"
                    onclick="filterData('ditolak')">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Ditolak</h6>
                                <h2 class="mb-0 text-danger"><?= $total_ditolak ?></h2>
                            </div>
                            <i class="fas fa-times-circle stat-icon text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card shadow-sm" style="border-left: 4px solid #ffc107;"
                    onclick="filterData('belum')">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Belum Diumumkan</h6>
                                <h2 class="mb-0 text-warning"><?= $total_belum ?></h2>
                            </div>
                            <i class="fas fa-clock stat-icon text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card shadow-sm" style="border-left: 4px solid #17a2b8;"
                    onclick="filterData('lulus_berkas')">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Lulus Berkas (siap diumumkan)</h6>
                                <h2 class="mb-0 text-info"><?= $total_lulus_berkas ?></h2>
                            </div>
                            <i class="fas fa-file-alt stat-icon text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter & Search -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div class="btn-group flex-wrap">
                <a href="?filter=semua"
                    class="btn filter-btn <?= $filter == 'semua' ? 'active btn-primary' : 'btn-outline-secondary' ?>">
                    <i class="fas fa-list"></i> Semua
                </a>
                <a href="?filter=diterima"
                    class="btn filter-btn <?= $filter == 'diterima' ? 'active btn-primary' : 'btn-outline-secondary' ?>">
                    <i class="fas fa-check-circle"></i> Diterima
                </a>
                <a href="?filter=ditolak"
                    class="btn filter-btn <?= $filter == 'ditolak' ? 'active btn-primary' : 'btn-outline-secondary' ?>">
                    <i class="fas fa-times-circle"></i> Ditolak
                </a>
                <a href="?filter=belum"
                    class="btn filter-btn <?= $filter == 'belum' ? 'active btn-primary' : 'btn-outline-secondary' ?>">
                    <i class="fas fa-clock"></i> Belum Diumumkan
                </a>
                <a href="?filter=lulus_berkas"
                    class="btn filter-btn <?= $filter == 'lulus_berkas' ? 'active btn-primary' : 'btn-outline-secondary' ?>">
                    <i class="fas fa-file-alt"></i> Siap Diumumkan
                </a>
            </div>
            <form method="GET" class="d-flex">
                <input type="hidden" name="filter" value="<?= $filter ?>">
                <div class="search-box d-flex align-items-center">
                    <i class="fas fa-search text-muted me-2"></i>
                    <input type="text" name="search" class="form-control border-0"
                        placeholder="Cari nama, email, atau no HP..." value="<?= htmlspecialchars($search) ?>">
                    <button type="submit" class="btn btn-link text-primary">Cari</button>
                </div>
            </form>
        </div>

        <!-- Bulk Action (Opsional) -->
        <?php if ($filter == 'lulus_berkas' && $total_lulus_berkas > 0): ?>
            <div class="bulk-action">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-check-double text-success me-2"></i>
                        <strong>Aksi Massal</strong>
                        <small class="text-muted ms-2">Terapkan ke semua peserta yang siap diumumkan</small>
                    </div>
                    <div>
                        <button class="btn btn-success btn-sm" onclick="bulkAnnounce('diterima')">
                            <i class="fas fa-check"></i> Terima Semua
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="bulkAnnounce('ditolak')">
                            <i class="fas fa-times"></i> Tolak Semua
                        </button>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Table Data -->
        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>
                                <input type="checkbox" id="selectAll" onclick="toggleSelectAll()">
                            </th>
                            <th>No</th>
                            <th><i class="fas fa-user"></i> Nama Lengkap</th>
                            <th><i class="fas fa-envelope"></i> Email</th>
                            <th><i class="fas fa-phone"></i> No HP</th>
                            <th><i class="fas fa-tag"></i> Status Berkas</th>
                            <th><i class="fas fa-megaphone"></i> Pengumuman</th>
                            <th><i class="fas fa-cogs"></i> Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0):
                            $no = 1;
                            while ($row = $result->fetch_assoc()):
                                $berkas_class = '';
                                $berkas_text = '';
                                switch ($row['status_berkas']) {
                                    case 'pending':
                                        $berkas_class = 'status-pending';
                                        $berkas_text = '⏳ Menunggu';
                                        break;
                                    case 'lulus':
                                        $berkas_class = 'status-lulus';
                                        $berkas_text = '✅ Lulus';
                                        break;
                                    case 'tidak_lulus':
                                        $berkas_class = 'status-tidak';
                                        $berkas_text = '❌ Tidak Lulus';
                                        break;
                                }

                                $pengumuman_class = '';
                                $pengumuman_text = '';
                                switch ($row['status_pengumuman']) {
                                    case 'diterima':
                                        $pengumuman_class = 'status-diterima';
                                        $pengumuman_text = '🎉 Diterima';
                                        break;
                                    case 'ditolak':
                                        $pengumuman_class = 'status-ditolak';
                                        $pengumuman_text = '😞 Ditolak';
                                        break;
                                    default:
                                        $pengumuman_class = 'status-belum';
                                        $pengumuman_text = '⏳ Belum';
                                        break;
                                }

                                $disabled = ($row['status_berkas'] != 'lulus') ? 'disabled' : '';
                                ?>
                                <tr
                                    onclick="showDetail(<?= $row['id'] ?>, '<?= htmlspecialchars($row['nama_lengkap']) ?>', '<?= htmlspecialchars($row['email']) ?>', '<?= htmlspecialchars($row['no_hp']) ?>', '<?= addslashes($row['alamat']) ?>', '<?= $row['status_berkas'] ?>', '<?= $row['status_pengumuman'] ?>', '<?= $row['created_at'] ?>')">
                                    <td>
                                        <input type="checkbox" class="select-item" value="<?= $row['id'] ?>" <?= $disabled ?>
                                            onclick="event.stopPropagation()">
                                    </td>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                    <td><?= htmlspecialchars($row['no_hp']) ?></td>
                                    <td><span class="status-badge <?= $berkas_class ?>"><?= $berkas_text ?></span></td>
                                    <td><span class="status-badge <?= $pengumuman_class ?>"><?= $pengumuman_text ?></span></td>
                                    <td onclick="event.stopPropagation()">
                                        <?php if ($row['status_berkas'] == 'lulus' && $row['status_pengumuman'] == 'belum'): ?>
                                            <a href="proses_pengumuman.php?id=<?= $row['id'] ?>&pengumuman=diterima"
                                                class="btn btn-sm btn-success btn-action"
                                                onclick="return confirm('Terima peserta ini?')">
                                                <i class="fas fa-check"></i> Terima
                                            </a>
                                            <a href="proses_pengumuman.php?id=<?= $row['id'] ?>&pengumuman=ditolak"
                                                class="btn btn-sm btn-danger btn-action"
                                                onclick="return confirm('Tolak peserta ini?')">
                                                <i class="fas fa-times"></i> Tolak
                                            </a>
                                        <?php elseif ($row['status_pengumuman'] != 'belum'): ?>
                                            <a href="proses_pengumuman.php?id=<?= $row['id'] ?>&pengumuman=belum"
                                                class="btn btn-sm btn-warning btn-action"
                                                onclick="return confirm('Reset pengumuman ke belum?')">
                                                <i class="fas fa-undo"></i> Reset
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">Tidak dapat diumumkan (berkas
                                                <?= $row['status_berkas'] ?>)</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                    <h5 class="text-muted">Tidak ada data pendaftar</h5>
                                    <p class="text-muted">Silakan cek filter atau search yang Anda gunakan</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Back to Dashboard Button (DI BAWAH) -->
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

    <!-- Modal Detail Pendaftar -->
    <div class="modal fade" id="detailModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-user-circle"></i> Detail Pendaftar
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row" id="modalContent">
                        <!-- Content akan diisi via JS -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Tutup
                    </button>
                    <div id="modalActions">
                        <!-- Action buttons akan diisi via JS -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function filterData(status) {
            window.location.href = `?filter=${status}`;
        }

        function toggleSelectAll() {
            const selectAll = document.getElementById('selectAll');
            const checkboxes = document.querySelectorAll('.select-item');
            checkboxes.forEach(cb => {
                if (!cb.disabled) {
                    cb.checked = selectAll.checked;
                }
            });
        }

        function bulkAnnounce(status) {
            const checkboxes = document.querySelectorAll('.select-item:checked');
            if (checkboxes.length === 0) {
                alert('Pilih minimal satu peserta!');
                return;
            }

            const ids = Array.from(checkboxes).map(cb => cb.value);
            const confirmMsg = status === 'diterima'
                ? `Terima ${ids.length} peserta?`
                : `Tolak ${ids.length} peserta?`;

            if (confirm(confirmMsg)) {
                // Kirim request ke proses bulk
                fetch('proses_bulk_pengumuman.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ ids: ids, status: status })
                }).then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.message);
                            location.reload();
                        } else {
                            alert('Gagal: ' + data.message);
                        }
                    });
            }
        }

        function showDetail(id, nama, email, no_hp, alamat, status_berkas, status_pengumuman, created_at) {
            const berkasBadge = {
                'lulus': '<span class="badge bg-success">✅ Lulus</span>',
                'tidak_lulus': '<span class="badge bg-danger">❌ Tidak Lulus</span>',
                'pending': '<span class="badge bg-warning">⏳ Menunggu</span>'
            }[status_berkas] || '<span class="badge bg-secondary">-</span>';

            const pengumumanBadge = {
                'diterima': '<span class="badge bg-success">🎉 Diterima</span>',
                'ditolak': '<span class="badge bg-danger">😞 Ditolak</span>',
                'belum': '<span class="badge bg-warning">⏳ Belum Diumumkan</span>'
            }[status_pengumuman] || '<span class="badge bg-secondary">-</span>';

            const modalContent = `
                <div class="col-md-6">
                    <div class="info-group mb-3">
                        <label class="text-muted small">Nama Lengkap</label>
                        <div class="fw-bold">${nama}</div>
                    </div>
                    <div class="info-group mb-3">
                        <label class="text-muted small">Email</label>
                        <div class="fw-bold">${email}</div>
                    </div>
                    <div class="info-group mb-3">
                        <label class="text-muted small">Nomor HP</label>
                        <div class="fw-bold">${no_hp}</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-group mb-3">
                        <label class="text-muted small">Tanggal Daftar</label>
                        <div class="fw-bold">${new Date(created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' })}</div>
                    </div>
                    <div class="info-group mb-3">
                        <label class="text-muted small">Status Berkas</label>
                        <div class="fw-bold">${berkasBadge}</div>
                    </div>
                    <div class="info-group mb-3">
                        <label class="text-muted small">Status Pengumuman</label>
                        <div class="fw-bold">${pengumumanBadge}</div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="info-group mb-3">
                        <label class="text-muted small">Alamat Lengkap</label>
                        <div class="fw-bold">${alamat}</div>
                    </div>
                </div>
            `;

            let modalActions = '';
            if (status_berkas === 'lulus' && status_pengumuman === 'belum') {
                modalActions = `
                    <a href="proses_pengumuman.php?id=${id}&pengumuman=diterima" class="btn btn-success" onclick="return confirm('Terima peserta ini?')">
                        <i class="fas fa-check"></i> Terima
                    </a>
                    <a href="proses_pengumuman.php?id=${id}&pengumuman=ditolak" class="btn btn-danger" onclick="return confirm('Tolak peserta ini?')">
                        <i class="fas fa-times"></i> Tolak
                    </a>
                `;
            } else if (status_pengumuman !== 'belum') {
                modalActions = `
                    <a href="proses_pengumuman.php?id=${id}&pengumuman=belum" class="btn btn-warning" onclick="return confirm('Reset pengumuman ke belum?')">
                        <i class="fas fa-undo"></i> Reset Pengumuman
                    </a>
                `;
            }

            document.getElementById('modalContent').innerHTML = modalContent;
            document.getElementById('modalActions').innerHTML = modalActions;

            new bootstrap.Modal(document.getElementById('detailModal')).show();
        }
    </script>
</body>

</html>