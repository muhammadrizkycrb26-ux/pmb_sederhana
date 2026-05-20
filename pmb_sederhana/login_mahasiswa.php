<?php
include 'config/database.php';
session_start();

if (isset($_SESSION['role']) && $_SESSION['role'] == 'mahasiswa') {
    header("Location: dashboard_mahasiswa.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];

    // Cari user berdasarkan email
    $sql = "SELECT p.*, u.id as user_id, u.role 
            FROM pendaftar p 
            JOIN users u ON p.id = u.pendaftar_id 
            WHERE p.email = '$username' AND u.role = 'mahasiswa'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verifikasi password (support MD5 lama & password_hash baru)
        $password_valid = false;

        if (password_verify($password, $user['password'])) {
            $password_valid = true;
        } elseif ($user['password'] === md5($password)) {
            // Migrasi dari MD5 ke password_hash
            $new_hash = password_hash($password, PASSWORD_DEFAULT);
            $conn->query("UPDATE pendaftar SET password = '$new_hash' WHERE id = " . $user['id']);
            $conn->query("UPDATE users SET password = '$new_hash' WHERE id = " . $user['user_id']);
            $password_valid = true;
        }

        if ($password_valid) {
            $_SESSION['role'] = 'mahasiswa';
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['pendaftar_id'] = $user['id'];
            $_SESSION['nama'] = $user['nama_lengkap'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['login_time'] = time();

            header("Location: dashboard_mahasiswa.php");
            exit();
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Email tidak terdaftar! Silakan <a href='daftar.php'>daftar terlebih dahulu</a>.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Mahasiswa - PMB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-card {
            border-radius: 20px;
            border: none;
            overflow: hidden;
        }

        .login-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 50px;
            padding: 12px;
            font-weight: bold;
        }

        .btn-login:hover {
            transform: scale(1.02);
            color: white;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-5">
                <!-- Card Daftar -->
                <div class="card login-card shadow-lg mb-4">
                    <div class="card-body text-center p-4">
                        <i class="fas fa-graduation-cap fa-3x text-primary mb-3"></i>
                        <h3 class="fw-bold">Daftar PMB</h3>
                        <p class="text-muted">Belum punya akun? Daftar sekarang</p>
                        <a href="daftar.php" class="btn btn-primary btn-lg w-100 rounded-pill">
                            <i class="fas fa-user-plus"></i> DAFTAR SEKARANG
                        </a>
                    </div>
                </div>

                <!-- Card Login -->
                <div class="card login-card shadow-lg">
                    <div class="login-header">
                        <i class="fas fa-sign-in-alt fa-2x mb-2"></i>
                        <h4 class="mb-0">Login Mahasiswa</h4>
                        <p class="mb-0 small">Masukkan email dan password Anda</p>
                    </div>
                    <div class="card-body p-4">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= $error ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-envelope"></i> Email
                                </label>
                                <input type="email" name="username" class="form-control form-control-lg"
                                    placeholder="Masukkan email Anda" required autofocus>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-lock"></i> Password
                                </label>
                                <input type="password" name="password" class="form-control form-control-lg"
                                    placeholder="Masukkan password" required>
                            </div>
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="remember">
                                <label class="form-check-label" for="remember">Ingat saya</label>
                            </div>
                            <button type="submit" class="btn btn-login w-100 btn-lg text-white">
                                <i class="fas fa-arrow-right"></i> LOGIN SEKARANG
                            </button>
                        </form>

                        <div class="text-center mt-3">
                            <a href="lupa_password.php" class="text-decoration-none">
                                <i class="fas fa-key"></i> Lupa Password?
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>