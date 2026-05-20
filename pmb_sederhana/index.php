<?php
// Tidak perlu include apapun untuk halaman publik sederhana
// Tapi jika ada session untuk cek login, bisa ditambahkan
session_start();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PMB - Penerimaan Mahasiswa Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .hero-section {
            padding: 80px 0;
            color: white;
        }

        .card-custom {
            border-radius: 20px;
            border: none;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
            background: white;
        }

        .card-custom:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }

        .icon-circle {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .icon-circle i {
            font-size: 35px;
            color: white;
        }

        .btn-custom {
            border-radius: 50px;
            padding: 10px 25px;
            font-weight: 600;
        }

        footer {
            margin-top: 60px;
            text-align: center;
            color: rgba(255, 255, 255, 0.7);
            padding: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Hero Section -->
        <div class="hero-section text-center">
            <h1 class="display-4 fw-bold mb-3">🎓 Selamat Datang di PMB</h1>
            <p class="lead mb-0">Penerimaan Mahasiswa Baru Tahun Akademik 2026/2027</p>
        </div>

        <!-- Card Menu -->
        <div class="row justify-content-center g-4">
            <!-- Card Pendaftaran -->
            <div class="col-md-4">
                <div class="card-custom shadow p-4 text-center" onclick="location.href='daftar.php'">
                    <div class="icon-circle">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h4 class="mb-2">📝 Pendaftaran Online</h4>
                    <p class="text-muted small">Belum punya akun? Daftar sekarang</p>
                    <button class="btn btn-primary btn-custom mt-2">
                        <i class="fas fa-arrow-right"></i> DAFTAR SEKARANG
                    </button>
                </div>
            </div>

            <!-- Card Cek Hasil / Login Mahasiswa -->
            <div class="col-md-4">
                <div class="card-custom shadow p-4 text-center" onclick="location.href='login_mahasiswa.php'">
                    <div class="icon-circle">
                        <i class="fas fa-search"></i>
                    </div>
                    <h4 class="mb-2">🔍 Cek Hasil Pendaftaran</h4>
                    <p class="text-muted small">Sudah punya akun? Login disini</p>
                    <button class="btn btn-success btn-custom mt-2">
                        <i class="fas fa-sign-in-alt"></i> LOGIN SEKARANG
                    </button>
                </div>
            </div>

            <!-- Card Login Admin -->
            <div class="col-md-4">
                <div class="card-custom shadow p-4 text-center" onclick="location.href='admin/login.php'">
                    <div class="icon-circle">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <h4 class="mb-2">🔐 Login Admin</h4>
                    <p class="text-muted small">Akses khusus administrator</p>
                    <button class="btn btn-dark btn-custom mt-2">
                        <i class="fas fa-lock"></i> LOGIN ADMIN
                    </button>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer>
            <small>&copy; 2026 PMB - Penerimaan Mahasiswa Baru. All Rights Reserved.</small>
        </footer>
    </div>

    <script>
        // Efek klik pada card
        document.querySelectorAll('.card-custom').forEach(card => {
            card.style.cursor = 'pointer';
        });
    </script>
</body>

</html>