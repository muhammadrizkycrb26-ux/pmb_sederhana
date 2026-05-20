<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Mahasiswa Baru - PMB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 40px 0;
        }

        .register-card {
            border-radius: 20px;
            border: none;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .register-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .register-header i {
            font-size: 60px;
            margin-bottom: 15px;
        }

        .register-body {
            padding: 30px;
            background: white;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
        }

        .input-group-custom {
            border-radius: 10px;
            border: 1px solid #ddd;
            transition: all 0.3s;
            margin-bottom: 5px;
        }

        .input-group-custom:focus-within {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .input-group-custom .input-group-text {
            background: transparent;
            border: none;
            color: #667eea;
        }

        .input-group-custom input,
        .input-group-custom textarea,
        .input-group-custom select {
            border: none;
            box-shadow: none;
            padding: 12px 0;
        }

        .btn-register {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 50px;
            padding: 14px;
            font-weight: bold;
            font-size: 16px;
            transition: transform 0.3s ease;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            color: white;
        }

        .password-requirement {
            font-size: 12px;
            color: #6c757d;
            margin-top: 5px;
        }

        .password-requirement i {
            margin-right: 5px;
        }

        .requirement-met {
            color: #28a745;
        }

        .requirement-unmet {
            color: #dc3545;
        }

        .file-upload {
            border: 2px dashed #ddd;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .file-upload:hover {
            border-color: #667eea;
            background: #f8f9ff;
        }

        .file-upload i {
            font-size: 40px;
            color: #667eea;
            margin-bottom: 10px;
        }

        .file-name {
            font-size: 12px;
            margin-top: 10px;
            color: #666;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-7">
                <div class="register-card shadow">
                    <div class="register-header">
                        <i class="fas fa-user-graduate"></i>
                        <h2 class="mb-0">Pendaftaran Mahasiswa Baru</h2>
                        <p class="mb-0 opacity-75">Tahun Akademik 2026/2027</p>
                    </div>
                    <div class="register-body">
                        <form action="proses_daftar.php" method="POST" enctype="multipart/form-data" id="registerForm">
                            <!-- Data Diri -->
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-user text-primary"></i> Nama Lengkap
                                    </label>
                                    <div class="input-group-custom d-flex align-items-center p-2">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        <input type="text" name="nama" class="form-control"
                                            placeholder="Masukkan nama lengkap" required>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-envelope text-primary"></i> Email
                                    </label>
                                    <div class="input-group-custom d-flex align-items-center p-2">
                                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                        <input type="email" name="email" class="form-control"
                                            placeholder="contoh@email.com" required>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-phone text-primary"></i> Nomor HP
                                    </label>
                                    <div class="input-group-custom d-flex align-items-center p-2">
                                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                        <input type="tel" name="no_hp" class="form-control" placeholder="081234567890"
                                            required>
                                    </div>
                                </div>

                                <div class="col-12 mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-map-marker-alt text-primary"></i> Alamat
                                    </label>
                                    <div class="input-group-custom d-flex align-items-start p-2">
                                        <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                        <textarea name="alamat" class="form-control" rows="3"
                                            placeholder="Masukkan alamat lengkap" required></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Password Section -->
                            <div class="border-top pt-3 mt-2">
                                <h5 class="mb-3">
                                    <i class="fas fa-lock text-warning"></i> Buat Akun Login
                                </h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-lock text-primary"></i> Password
                                        </label>
                                        <div class="input-group-custom d-flex align-items-center p-2">
                                            <span class="input-group-text"><i class="fas fa-key"></i></span>
                                            <input type="password" name="password" id="password" class="form-control"
                                                placeholder="Minimal 6 karakter" required>
                                            <span class="input-group-text" onclick="togglePassword('password')"
                                                style="cursor: pointer;">
                                                <i class="fas fa-eye-slash"></i>
                                            </span>
                                        </div>
                                        <div class="password-requirement" id="passwordReq">
                                            <i class="fas fa-circle" style="font-size: 8px;"></i> Minimal 6 karakter
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-check-circle text-primary"></i> Konfirmasi Password
                                        </label>
                                        <div class="input-group-custom d-flex align-items-center p-2">
                                            <span class="input-group-text"><i class="fas fa-check"></i></span>
                                            <input type="password" name="konfirmasi_password" id="konfirmasi_password"
                                                class="form-control" placeholder="Ketik ulang password" required>
                                            <span class="input-group-text"
                                                onclick="togglePassword('konfirmasi_password')"
                                                style="cursor: pointer;">
                                                <i class="fas fa-eye-slash"></i>
                                            </span>
                                        </div>
                                        <div class="password-requirement" id="confirmReq">
                                            <i class="fas fa-circle" style="font-size: 8px;"></i> Masukkan password yang
                                            sama
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Upload Dokumen -->
                            <div class="border-top pt-3 mt-2">
                                <h5 class="mb-3">
                                    <i class="fas fa-upload text-success"></i> Upload Dokumen
                                </h5>
                                <div class="file-upload" onclick="document.getElementById('dokumen').click()">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <p class="mb-0">Klik untuk upload file</p>
                                    <small class="text-muted">Format: PDF, JPG, JPEG, PNG (Maks 5MB)</small>
                                    <div id="file-name" class="file-name"></div>
                                </div>
                                <input type="file" name="dokumen" id="dokumen" class="d-none"
                                    accept=".pdf,.jpg,.jpeg,.png" required>
                            </div>

                            <!-- Terms & Conditions -->
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" id="terms" required>
                                <label class="form-check-label" for="terms">
                                    Saya menyatakan bahwa data yang saya isikan adalah benar dan lengkap
                                </label>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" class="btn btn-register text-white" id="submitBtn">
                                    <i class="fas fa-paper-plane"></i> Daftar Sekarang
                                </button>
                                <a href="index.php" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = field.nextElementSibling.querySelector('i');
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }

        // Password validation
        const password = document.getElementById('password');
        const konfirmasi = document.getElementById('konfirmasi_password');
        const passwordReq = document.getElementById('passwordReq');
        const confirmReq = document.getElementById('confirmReq');
        const submitBtn = document.getElementById('submitBtn');

        function validatePassword() {
            let isValid = true;

            // Cek panjang password
            if (password.value.length >= 6) {
                passwordReq.innerHTML = '<i class="fas fa-check-circle text-success"></i> Password valid (minimal 6 karakter)';
                passwordReq.classList.add('requirement-met');
                passwordReq.classList.remove('requirement-unmet');
            } else {
                passwordReq.innerHTML = '<i class="fas fa-times-circle text-danger"></i> Password minimal 6 karakter';
                passwordReq.classList.add('requirement-unmet');
                passwordReq.classList.remove('requirement-met');
                isValid = false;
            }

            // Cek konfirmasi password
            if (konfirmasi.value === password.value && konfirmasi.value !== '') {
                confirmReq.innerHTML = '<i class="fas fa-check-circle text-success"></i> Password cocok';
                confirmReq.classList.add('requirement-met');
                confirmReq.classList.remove('requirement-unmet');
            } else if (konfirmasi.value !== '') {
                confirmReq.innerHTML = '<i class="fas fa-times-circle text-danger"></i> Password tidak cocok';
                confirmReq.classList.add('requirement-unmet');
                confirmReq.classList.remove('requirement-met');
                isValid = false;
            } else {
                confirmReq.innerHTML = '<i class="fas fa-circle" style="font-size: 8px;"></i> Masukkan password yang sama';
                confirmReq.classList.remove('requirement-met', 'requirement-unmet');
            }

            return isValid;
        }

        password.addEventListener('keyup', validatePassword);
        konfirmasi.addEventListener('keyup', validatePassword);

        // File upload preview
        document.getElementById('dokumen').addEventListener('change', function (e) {
            const fileName = e.target.files[0]?.name;
            const fileDiv = document.getElementById('file-name');
            if (fileName) {
                fileDiv.innerHTML = `<i class="fas fa-file"></i> ${fileName}`;
                fileDiv.style.color = '#28a745';
            } else {
                fileDiv.innerHTML = '';
            }
        });

        // Form validation sebelum submit
        document.getElementById('registerForm').addEventListener('submit', function (e) {
            if (!validatePassword()) {
                e.preventDefault();
                alert('Mohon periksa kembali password Anda!');
                return false;
            }

            const terms = document.getElementById('terms');
            if (!terms.checked) {
                e.preventDefault();
                alert('Silakan setujui syarat dan ketentuan!');
                return false;
            }

            const file = document.getElementById('dokumen').files[0];
            if (!file) {
                e.preventDefault();
                alert('Silakan upload dokumen pendukung!');
                return false;
            }

            // Cek ukuran file (max 5MB)
            if (file.size > 5 * 1024 * 1024) {
                e.preventDefault();
                alert('Ukuran file terlalu besar! Maksimal 5MB.');
                return false;
            }
        });
    </script>
</body>

</html>