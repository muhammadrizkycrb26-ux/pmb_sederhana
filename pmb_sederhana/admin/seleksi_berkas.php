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
$where = "";
if ($filter == 'pending') {
    $where = "WHERE status_berkas = 'pending'";
} elseif ($filter == 'lulus') {
    $where = "WHERE status_berkas = 'lulus'";
} elseif ($filter == 'tidak_lulus') {
    $where = "WHERE status_berkas = 'tidak_lulus'";
}

if (!empty($search)) {
    $search = mysqli_real_escape_string($conn, $search);
    $where .= (empty($where) ? "WHERE" : "AND") . " (nama_lengkap LIKE '%$search%' OR email LIKE '%$search%' OR no_hp LIKE '%$search%')";
}

$sql = "SELECT * FROM pendaftar $where ORDER BY created_at DESC";
$result = $conn->query($sql);

// Statistik
$total_pending = $conn->query("SELECT COUNT(*) as total FROM pendaftar WHERE status_berkas='pending'")->fetch_assoc()['total'];
$total_lulus = $conn->query("SELECT COUNT(*) as total FROM pendaftar WHERE status_berkas='lulus'")->fetch_assoc()['total'];
$total_tidak = $conn->query("SELECT COUNT(*) as total FROM pendaftar WHERE status_berkas='tidak_lulus'")->fetch_assoc()['total'];
$total_semua = $conn->query("SELECT COUNT(*) as total FROM pendaftar")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seleksi Berkas - Admin PMB</title>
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

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-lulus {
            background: #d4edda;
            color: #155724;
        }

        .status-tidak {
            background: #f8d7da;
            color: #721c24;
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
            <a href="index.php" class="nav-link">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="seleksi_berkas.php" class="nav-link active">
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
    <div class="main-content fade-in">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">
                    <i class="fas fa-file-alt text-primary"></i> Seleksi Berkas
                </h2>
                <p class="text-muted mb-0">Kelola dan verifikasi berkas pendaftar</p>
            </div>
            <div class="text-end">
                <span class="badge bg-primary p-2">
                    <i class="fas fa-calendar"></i> <?= date('d F Y') ?>
                </span>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card stat-card shadow-sm" onclick="filterData('semua')">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Total Pendaftar</h6>
                                <h2 class="mb-0"><?= $total_semua ?></h2>
                            </div>
                            <i class="fas fa-users stat-icon text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card shadow-sm" style="border-left: 4px solid #ffc107;"
                    onclick="filterData('pending')">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Menunggu Seleksi</h6>
                                <h2 class="mb-0 text-warning"><?= $total_pending ?></h2>
                            </div>
                            <i class="fas fa-hourglass-half stat-icon text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card shadow-sm" style="border-left: 4px solid #28a745;"
                    onclick="filterData('lulus')">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Lulus Seleksi</h6>
                                <h2 class="mb-0 text-success"><?= $total_lulus ?></h2>
                            </div>
                            <i class="fas fa-check-circle stat-icon text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card shadow-sm" style="border-left: 4px solid #dc3545;"
                    onclick="filterData('tidak_lulus')">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Tidak Lulus</h6>
                                <h2 class="mb-0 text-danger"><?= $total_tidak ?></h2>
                            </div>
                            <i class="fas fa-times-circle stat-icon text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter & Search -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div class="btn-group">
                <a href="?filter=semua"
                    class="btn filter-btn <?= $filter == 'semua' ? 'active btn-primary' : 'btn-outline-secondary' ?>">
                    <i class="fas fa-list"></i> Semua
                </a>
                <a href="?filter=pending"
                    class="btn filter-btn <?= $filter == 'pending' ? 'active btn-primary' : 'btn-outline-secondary' ?>">
                    <i class="fas fa-hourglass-half"></i> Menunggu
                </a>
                <a href="?filter=lulus"
                    class="btn filter-btn <?= $filter == 'lulus' ? 'active btn-primary' : 'btn-outline-secondary' ?>">
                    <i class="fas fa-check-circle"></i> Lulus
                </a>
                <a href="?filter=tidak_lulus"
                    class="btn filter-btn <?= $filter == 'tidak_lulus' ? 'active btn-primary' : 'btn-outline-secondary' ?>">
                    <i class="fas fa-times-circle"></i> Tidak Lulus
                </a>
            </div>
            <form method="GET" class="d-flex">
                <input type="hidden" name="filter" value="<?= $filter ?>">
                <div class="search-box d-flex align-items-center bg-white">
                    <i class="fas fa-search text-muted me-2"></i>
                    <input type="text" name="search" class="form-control border-0"
                        placeholder="Cari nama, email, atau no HP..." value="<?= htmlspecialchars($search) ?>">
                    <button type="submit" class="btn btn-link text-primary">Cari</button>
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
                            <th><i class="fas fa-calendar"></i> Tgl Daftar</th>
                            <th><i class="fas fa-file"></i> Dokumen</th>
                            <th><i class="fas fa-tag"></i> Status</th>
                            <th><i class="fas fa-cogs"></i> Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0):
                            $no = 1;
                            while ($row = $result->fetch_assoc()):
                                $status_class = '';
                                $status_text = '';
                                switch ($row['status_berkas']) {
                                    case 'pending':
                                        $status_class = 'status-pending';
                                        $status_text = '⏳ Menunggu';
                                        break;
                                    case 'lulus':
                                        $status_class = 'status-lulus';
                                        $status_text = '✅ Lulus';
                                        break;
                                    case 'tidak_lulus':
                                        $status_class = 'status-tidak';
                                        $status_text = '❌ Tidak Lulus';
                                        break;
                                }
                                ?>
                                <tr
                                    onclick="showDetail(<?= $row['id'] ?>, '<?= $row['nama_lengkap'] ?>', '<?= $row['email'] ?>', '<?= $row['no_hp'] ?>', '<?= addslashes($row['alamat']) ?>', '<?= $row['dokumen_path'] ?>', '<?= $row['status_berkas'] ?>', '<?= $row['created_at'] ?>')">
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <div class="fw-bold"><?= htmlspecialchars($row['nama_lengkap']) ?></div>
                                    </td>
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                    <td><?= htmlspecialchars($row['no_hp']) ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                                    <td>
                                        <a href="../<?= $row['dokumen_path'] ?>" target="_blank"
                                            class="btn btn-sm btn-outline-info" onclick="event.stopPropagation()">
                                            <i class="fas fa-eye"></i> Lihat
                                        </a>
                                    </td>
                                    <td>
                                        <span class="status-badge <?= $status_class ?>"><?= $status_text ?></span>
                                    </td>
                                    <td onclick="event.stopPropagation()">
                                        <?php if ($row['status_berkas'] == 'pending'): ?>
                                            <a href="proses_seleksi.php?id=<?= $row['id'] ?>&status=lulus"
                                                class="btn btn-sm btn-success btn-action"
                                                onclick="return confirm('Luluskan seleksi berkas ini?')">
                                                <i class="fas fa-check"></i> Lulus
                                            </a>
                                            <a href="proses_seleksi.php?id=<?= $row['id'] ?>&status=tidak_lulus"
                                                class="btn btn-sm btn-danger btn-action"
                                                onclick="return confirm('Tolak seleksi berkas ini?')">
                                                <i class="fas fa-times"></i> Tolak
                                            </a>
                                        <?php else: ?>
                                            <a href="proses_seleksi.php?id=<?= $row['id'] ?>&status=pending"
                                                class="btn btn-sm btn-warning btn-action"
                                                onclick="return confirm('Reset status ke pending?')">
                                                <i class="fas fa-undo"></i> Reset
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                    <h5 class="text-muted">Belum ada data pendaftar</h5>
                                    <p class="text-muted">Silakan tunggu pendaftar baru</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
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

        function showDetail(id, nama, email, no_hp, alamat, dokumen, status, created_at) {
            const statusBadge = {
                'pending': '<span class="badge bg-warning">⏳ Menunggu Seleksi</span>',
                'lulus': '<span class="badge bg-success">✅ Lulus Seleksi</span>',
                'tidak_lulus': '<span class="badge bg-danger">❌ Tidak Lulus</span>'
            }[status] || '<span class="badge bg-secondary">-</span>';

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
                        <label class="text-muted small">Status Seleksi</label>
                        <div class="fw-bold">${statusBadge}</div>
                    </div>
                    <div class="info-group mb-3">
                        <label class="text-muted small">Dokumen</label>
                        <div><a href="../${dokumen}" target="_blank" class="btn btn-sm btn-info"><i class="fas fa-file-pdf"></i> Lihat Dokumen</a></div>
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
            if (status === 'pending') {
                modalActions = `
                    <a href="proses_seleksi.php?id=${id}&status=lulus" class="btn btn-success" onclick="return confirm('Luluskan seleksi berkas ini?')">
                        <i class="fas fa-check"></i> Luluskan
                    </a>
                    <a href="proses_seleksi.php?id=${id}&status=tidak_lulus" class="btn btn-danger" onclick="return confirm('Tolak seleksi berkas ini?')">
                        <i class="fas fa-times"></i> Tolak
                    </a>
                `;
            } else {
                modalActions = `
                    <a href="proses_seleksi.php?id=${id}&status=pending" class="btn btn-warning" onclick="return confirm('Reset status ke pending?')">
                        <i class="fas fa-undo"></i> Reset Status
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