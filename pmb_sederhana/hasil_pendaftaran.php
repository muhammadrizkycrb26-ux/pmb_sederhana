<?php include 'config/database.php'; ?>
<!DOCTYPE html>
<html>

<head>
    <title>Cek Hasil Pendaftaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h3>Cek Status Pendaftaran</h3>
        <form method="GET">
            <input type="email" name="email" class="form-control mb-2" placeholder="Masukkan Email" required>
            <button type="submit" class="btn btn-success">Cek</button>
        </form>

        <?php if (isset($_GET['email'])):
            $email = $_GET['email'];
            $result = $conn->query("SELECT * FROM pendaftar WHERE email='$email'");
            if ($row = $result->fetch_assoc()):
                ?>
                <div class="card mt-4 p-3">
                    <p><strong>Nama:</strong>
                        <?= $row['nama_lengkap'] ?>
                    </p>
                    <p><strong>Status Berkas:</strong>
                        <?= $row['status_berkas'] ?>
                    </p>
                    <p><strong>Hasil Akhir:</strong>
                        <?= $row['status_pengumuman'] ?>
                    </p>
                    <p><strong>Daftar Ulang:</strong>
                        <?= $row['status_daftar_ulang'] ?>
                    </p>
                    <p><strong>OSPEK:</strong>
                        <?= $row['status_ospek'] ?>
                    </p>
                </div>
            <?php else:
                echo "<div class='alert alert-danger'>Email tidak ditemukan</div>"; endif; endif; ?>
    </div>
</body>

</html>