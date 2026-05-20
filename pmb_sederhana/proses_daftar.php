<?php
include 'config/database.php';
session_start();

// ========== CEK METHOD ==========
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: daftar.php");
    exit();
}

// ========== AMBIL DAN BERSIHKAN DATA ==========
$nama = mysqli_real_escape_string($conn, trim($_POST['nama']));
$email = mysqli_real_escape_string($conn, trim($_POST['email']));
$password = $_POST['password'];
$konfirmasi = $_POST['konfirmasi_password'];
$no_hp = mysqli_real_escape_string($conn, trim($_POST['no_hp']));
$alamat = mysqli_real_escape_string($conn, trim($_POST['alamat']));

// ========== VALIDASI INPUT ==========
$errors = [];

// Validasi nama
if (empty($nama)) {
    $errors[] = "Nama lengkap harus diisi";
}

// Validasi email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Format email tidak valid";
}

// Cek email sudah terdaftar
$cek_email = $conn->query("SELECT id FROM pendaftar WHERE email = '$email'");
if ($cek_email->num_rows > 0) {
    $errors[] = "Email sudah terdaftar! Silakan login.";
}

// Validasi password
if (strlen($password) < 6) {
    $errors[] = "Password minimal 6 karakter";
}
if ($password !== $konfirmasi) {
    $errors[] = "Password dan konfirmasi password tidak sama";
}

// Validasi nomor HP
if (!preg_match('/^[0-9]{10,13}$/', $no_hp)) {
    $errors[] = "Nomor HP harus berupa angka (10-13 digit)";
}

// Validasi alamat
if (empty($alamat)) {
    $errors[] = "Alamat harus diisi";
}

// ========== VALIDASI UPLOAD FILE ==========
if (!isset($_FILES['dokumen']) || $_FILES['dokumen']['error'] !== UPLOAD_ERR_OK) {
    $errors[] = "Silakan upload dokumen pendukung";
}

// Jika ada error, tampilkan dan redirect
if (!empty($errors)) {
    $error_msg = implode("\\n", $errors);
    echo "<script>alert('$error_msg'); window.location='daftar.php';</script>";
    exit();
}

// ========== PROSES UPLOAD FILE ==========
$target_dir = "uploads/";
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

$file = $_FILES['dokumen'];
$file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$allowed_ext = ['pdf', 'jpg', 'jpeg', 'png'];

if (!in_array($file_ext, $allowed_ext)) {
    echo "<script>alert('Format file tidak didukung! Gunakan: PDF, JPG, JPEG, PNG'); window.location='daftar.php';</script>";
    exit();
}

if ($file['size'] > 5 * 1024 * 1024) {
    echo "<script>alert('Ukuran file terlalu besar! Maksimal 5MB'); window.location='daftar.php';</script>";
    exit();
}

$new_filename = time() . "_" . rand(1000, 9999) . "." . $file_ext;
$target_file = $target_dir . $new_filename;

if (!move_uploaded_file($file['tmp_name'], $target_file)) {
    echo "<script>alert('Gagal mengupload file. Silakan coba lagi.'); window.location='daftar.php';</script>";
    exit();
}

// ========== HASH PASSWORD ==========
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// ========== INSERT KE DATABASE ==========
$sql = "INSERT INTO pendaftar (nama_lengkap, email, password, no_hp, alamat, dokumen_path, 
        status_berkas, status_pengumuman, status_daftar_ulang, status_ospek) 
        VALUES ('$nama', '$email', '$hashed_password', '$no_hp', '$alamat', '$target_file', 
        'pending', 'belum', 'belum', 'belum')";

if ($conn->query($sql)) {
    $pendaftar_id = $conn->insert_id;

    // Cek apakah tabel users ada
    $check_table = $conn->query("SHOW TABLES LIKE 'users'");
    if ($check_table->num_rows == 0) {
        // Buat tabel users jika belum ada
        $create_users = "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            pendaftar_id INT NOT NULL,
            username VARCHAR(50) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            role ENUM('mahasiswa', 'admin') DEFAULT 'mahasiswa',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (pendaftar_id) REFERENCES pendaftar(id) ON DELETE CASCADE
        )";
        $conn->query($create_users);
    }

    // Insert ke tabel users untuk login
    $sql_user = "INSERT INTO users (pendaftar_id, username, password, role) 
                 VALUES ($pendaftar_id, '$email', '$hashed_password', 'mahasiswa')";

    if (!$conn->query($sql_user)) {
        // Rollback: hapus data pendaftar dan file jika gagal buat akun
        $conn->query("DELETE FROM pendaftar WHERE id = $pendaftar_id");
        unlink($target_file);
        echo "<script>alert('Gagal membuat akun. Silakan coba lagi.'); window.location='daftar.php';</script>";
        exit();
    }

    // ========== TAMPILKAN HASIL SUKSES ==========
    ?>
    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Pendaftaran Berhasil - PMB</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            body {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }

            .success-card {
                border-radius: 20px;
                border: none;
                overflow: hidden;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            }

            .success-header {
                background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
                color: white;
                padding: 40px;
                text-align: center;
            }

            .success-header i {
                font-size: 80px;
                margin-bottom: 20px;
            }

            .info-box {
                background: #f8f9fa;
                border-radius: 15px;
                padding: 20px;
                margin: 20px 0;
            }

            .btn-login {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                border: none;
                border-radius: 50px;
                padding: 12px;
                font-weight: bold;
            }
        </style>
    </head>

    <body>
        <div class="container">
            <div class="row justify-content-center align-items-center min-vh-100">
                <div class="col-md-6">
                    <div class="success-card">
                        <div class="success-header">
                            <i class="fas fa-check-circle"></i>
                            <h2 class="mb-0">Pendaftaran Berhasil!</h2>
                            <p class="mb-0 opacity-75">Selamat bergabung di PMB 2026</p>
                        </div>
                        <div class="card-body p-4 bg-white">
                            <div class="text-center mb-4">
                                <h5>Halo, <strong><?= htmlspecialchars($nama) ?></strong>!</h5>
                                <p>Berikut adalah informasi akun Anda:</p>
                            </div>

                            <div class="info-box">
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-envelope fa-lg text-primary me-3"></i>
                                            <div>
                                                <small class="text-muted">Username (Email)</small>
                                                <div class="fw-bold"><?= htmlspecialchars($email) ?></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-lock fa-lg text-warning me-3"></i>
                                            <div>
                                                <small class="text-muted">Password</small>
                                                <div class="fw-bold">
                                                    <code><?= htmlspecialchars($password) ?></code>
                                                    <button class="btn btn-sm btn-outline-secondary ms-2"
                                                        onclick="copyPassword()">
                                                        <i class="fas fa-copy"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-warning small">
                                <i class="fas fa-exclamation-triangle"></i>
                                <strong>Catatan Penting:</strong><br>
                                - Simpan username dan password ini dengan aman.<br>
                                - Gunakan informasi di atas untuk login ke sistem.<br>
                                - Jangan berikan password kepada siapapun.
                            </div>

                            <div class="d-grid gap-2">
                                <a href="login_mahasiswa.php" class="btn btn-login text-white">
                                    <i class="fas fa-sign-in-alt"></i> Login ke Dashboard
                                </a>
                                <a href="index.php" class="btn btn-outline-secondary">
                                    <i class="fas fa-home"></i> Kembali ke Beranda
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function copyPassword() {
                const password = "<?= htmlspecialchars($password) ?>";
                navigator.clipboard.writeText(password);
                alert("Password berhasil disalin ke clipboard!");
            }
        </script>
    </body>

    </html>
    <?php
} else {
    // Hapus file yang sudah diupload jika query gagal
    if (isset($target_file) && file_exists($target_file)) {
        unlink($target_file);
    }
    echo "<script>alert('Error: " . $conn->error . "'); window.location='daftar.php';</script>";
}
?>