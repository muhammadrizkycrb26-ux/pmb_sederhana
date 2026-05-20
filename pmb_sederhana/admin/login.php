<?php
include '../config/database.php';
session_start();

// Jika sudah login sebagai admin, langsung redirect ke dashboard
if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
    header("Location: index.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Proteksi SQL Injection
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password_input = $_POST['password'];

    // Gunakan prepared statement untuk keamanan lebih baik
    $sql = "SELECT * FROM users WHERE username = ? AND role = 'admin'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();

        // Cek password (support MD5 lama dan password_hash baru)
        $password_valid = false;

        // Cek dengan MD5 (untuk user lama)
        if ($admin['password'] === md5($password_input)) {
            $password_valid = true;
            // Upgrade ke password_hash untuk keamanan lebih baik
            $new_hash = password_hash($password_input, PASSWORD_DEFAULT);
            $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $update_stmt->bind_param("si", $new_hash, $admin['id']);
            $update_stmt->execute();
            $update_stmt->close();
        }
        // Cek dengan password_hash (untuk user baru)
        elseif (password_verify($password_input, $admin['password'])) {
            $password_valid = true;
        }

        if ($password_valid) {
            $_SESSION['role'] = 'admin';
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['login_time'] = time();

            // Redirect ke dashboard admin
            header("Location: index.php");
            exit();
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username admin tidak ditemukan!";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - PMB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .admin-card {
            border-radius: 20px;
            border: none;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }

        .admin-header {
            background: linear-gradient(135deg, #0f3460 0%, #1a1a2e 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }

        .admin-header i {
            font-size: 60px;
            margin-bottom: 20px;
        }

        .admin-body {
            padding: 30px;
            background: white;
        }

        .btn-admin {
            background: linear-gradient(135deg, #0f3460 0%, #16213e 100%);
            border: none;
            border-radius: 50px;
            padding: 12px;
            font-weight: bold;
            font-size: 16px;
            transition: transform 0.3s ease;
        }

        .btn-admin:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #16213e 0%, #0f3460 100%);
        }

        .input-group-custom {
            border-radius: 10px;
            border: 1px solid #ddd;
            transition: all 0.3s;
        }

        .input-group-custom:focus-within {
            border-color: #0f3460;
            box-shadow: 0 0 0 3px rgba(15, 52, 96, 0.1);
        }

        .input-group-custom .input-group-text {
            background: transparent;
            border: none;
            color: #0f3460;
        }

        .input-group-custom input {
            border: none;
            box-shadow: none;
            padding: 12px 0;
        }

        .back-link {
            text-decoration: none;
            color: #666;
            transition: color 0.3s;
        }

        .back-link:hover {
            color: #0f3460;
        }
    </style>
</head>

<body>
    <div class="container login-container">
        <div class="row justify-content-center w-100">
            <div class="col-md-5 col-lg-4">
                <div class="admin-card">
                    <div class="admin-header">
                        <i class="fas fa-user-shield"></i>
                        <h3 class="mb-2">Admin Panel</h3>
                        <p class="mb-0 opacity-75">Penerimaan Mahasiswa Baru</p>
                    </div>
                    <div class="admin-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i> <?= htmlspecialchars($error) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if ($success): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i> <?= htmlspecialchars($success) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-user me-1"></i> Username
                                </label>
                                <div class="input-group-custom d-flex align-items-center p-2">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="text" name="username" class="form-control"
                                        placeholder="Masukkan username admin" required autofocus>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-lock me-1"></i> Password
                                </label>
                                <div class="input-group-custom d-flex align-items-center p-2">
                                    <span class="input-group-text"><i class="fas fa-key"></i></span>
                                    <input type="password" name="password" class="form-control"
                                        placeholder="Masukkan password" required>
                                </div>
                            </div>

                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="remember">
                                <label class="form-check-label" for="remember">
                                    <i class="fas fa-save"></i> Ingat saya
                                </label>
                            </div>

                            <button type="submit" class="btn btn-admin w-100 text-white">
                                <i class="fas fa-sign-in-alt me-2"></i> Login sebagai Admin
                            </button>
                        </form>

                        <hr class="my-4">

                        <div class="text-center">
                            <a href="../index.php" class="back-link">
                                <i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda
                            </a>
                        </div>

                        <div class="text-center mt-3">
                            <small class="text-muted">
                                <i class="fas fa-shield-alt"></i> Akses terbatas untuk administrator
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Optional: Simpan username ke localStorage jika remember me dicentang
        const rememberCheckbox = document.getElementById('remember');
        const usernameInput = document.querySelector('input[name="username"]');

        if (localStorage.getItem('admin_username')) {
            usernameInput.value = localStorage.getItem('admin_username');
            rememberCheckbox.checked = true;
        }

        rememberCheckbox.addEventListener('change', function () {
            if (this.checked) {
                localStorage.setItem('admin_username', usernameInput.value);
            } else {
                localStorage.removeItem('admin_username');
            }
        });
    </script>
</body>

</html>