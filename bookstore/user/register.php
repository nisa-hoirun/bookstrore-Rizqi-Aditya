<?php
session_start();
// Jika sudah login, redirect ke dashboard
if(isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - BookStore | Dua Kolom Elegan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(145deg, #e9f5e9 0%, #c8e6c9 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* decorative leaf pattern */
        body::before {
            content: "📚 🌿 📖 🌱";
            font-size: 180px;
            position: absolute;
            bottom: -30px;
            left: -50px;
            opacity: 0.08;
            white-space: nowrap;
            pointer-events: none;
            font-family: monospace;
            transform: rotate(-10deg);
        }

        body::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 30%, rgba(76,175,80,0.08) 0%, transparent 70%);
            pointer-events: none;
        }

        /* dua kolom container */
        .register-container {
            max-width: 1280px;
            width: 100%;
            background: white;
            border-radius: 48px;
            box-shadow: 0 35px 70px rgba(0, 0, 0, 0.2), 0 10px 25px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: transform 0.3s ease;
            position: relative;
            z-index: 2;
        }

        /* sisi kiri - brand & ilustrasi */
        .brand-section {
            background: linear-gradient(135deg, #0d4715 0%, #1b5e20 50%, #2e7d32 100%);
            padding: 50px 40px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .brand-section::before {
            content: "📖";
            font-size: 280px;
            position: absolute;
            bottom: -60px;
            right: -60px;
            opacity: 0.1;
            transform: rotate(15deg);
            pointer-events: none;
        }

        .brand-section::after {
            content: "🌿";
            font-size: 180px;
            position: absolute;
            top: 20px;
            left: -40px;
            opacity: 0.08;
            transform: rotate(-20deg);
            pointer-events: none;
        }

        .logo-large {
            margin-bottom: 40px;
            position: relative;
            z-index: 2;
        }

        .logo-icon-large {
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(2px);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }

        .logo-icon-large i {
            font-size: 2.5rem;
            color: white;
        }

        .brand-section h1 {
            font-size: 2.4rem;
            font-weight: 800;
            color: white;
            margin-bottom: 15px;
            letter-spacing: -0.3px;
        }

        .tagline {
            font-size: 1rem;
            color: rgba(255,255,255,0.85);
            line-height: 1.5;
            margin-bottom: 40px;
            max-width: 85%;
        }

        .feature-list {
            list-style: none;
            padding: 0;
            margin-top: 30px;
        }

        .feature-list li {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 22px;
            color: rgba(255,255,255,0.9);
            font-size: 0.95rem;
        }

        .feature-list li i {
            width: 32px;
            height: 32px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
        }

        .stats-badge {
            margin-top: 45px;
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 1.8rem;
            font-weight: 800;
            color: white;
            line-height: 1;
        }

        .stat-label {
            font-size: 0.7rem;
            color: rgba(255,255,255,0.7);
            letter-spacing: 0.5px;
        }

        /* sisi kanan - form register */
        .form-section {
            padding: 50px 45px;
            background: white;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header {
            margin-bottom: 32px;
        }

        .form-header h3 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1a2e1a;
            margin-bottom: 8px;
        }

        .form-header p {
            color: #7a8a7a;
            font-size: 0.85rem;
        }

        .input-group-custom {
            margin-bottom: 22px;
        }

        .input-group-custom label {
            font-size: 0.75rem;
            font-weight: 600;
            color: #3a4a3a;
            margin-bottom: 8px;
            display: block;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-group-custom label i {
            margin-right: 6px;
            color: #2e7d32;
        }

        .input-custom {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e8ece8;
            border-radius: 20px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            background: #f8faf8;
        }

        .input-custom:focus {
            outline: none;
            border-color: #4caf50;
            background: white;
            box-shadow: 0 0 0 4px rgba(76,175,80,0.1);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .input-custom {
            padding-right: 50px;
        }

        .toggle-password {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #aaa;
            transition: color 0.2s;
        }

        .toggle-password:hover {
            color: #2e7d32;
        }

        .help-text {
            font-size: 0.7rem;
            color: #8a9a8a;
            margin-top: 6px;
            display: block;
        }

        .btn-register {
            background: linear-gradient(135deg, #2e7d32, #4caf50);
            border: none;
            border-radius: 40px;
            padding: 14px;
            font-weight: 700;
            font-size: 1rem;
            color: white;
            width: 100%;
            transition: all 0.3s;
            cursor: pointer;
            margin-top: 10px;
            margin-bottom: 20px;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(46,125,50,0.3);
            background: linear-gradient(135deg, #1b5e20, #2e7d32);
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 20px 0 24px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e2e8e2;
        }

        .divider span {
            padding: 0 15px;
            color: #9eae9e;
            font-size: 0.75rem;
        }

        .login-link {
            text-align: center;
        }

        .login-link p {
            font-size: 0.85rem;
            color: #7a8a7a;
        }

        .login-link a {
            color: #2e7d32;
            text-decoration: none;
            font-weight: 600;
            transition: 0.2s;
        }

        .login-link a:hover {
            color: #1b5e20;
            text-decoration: underline;
        }

        /* alert modern */
        .alert-modern {
            background: #ffebee;
            border-left: 5px solid #c62828;
            border-radius: 18px;
            padding: 12px 18px;
            font-size: 0.8rem;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #b71c1c;
        }

        .alert-success-custom {
            background: #e8f5e9;
            border-left: 5px solid #2e7d32;
            color: #1b5e20;
        }

        /* responsive */
        @media (max-width: 992px) {
            .brand-section {
                padding: 40px 30px;
            }
            .form-section {
                padding: 40px 35px;
            }
            .brand-section h1 {
                font-size: 1.9rem;
            }
        }

        @media (max-width: 768px) {
            .register-container {
                border-radius: 32px;
            }
            .brand-section {
                text-align: center;
                align-items: center;
            }
            .tagline {
                max-width: 100%;
            }
            .feature-list {
                text-align: left;
                width: 100%;
            }
            .stats-badge {
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<div class="register-container">
    <div class="row g-0">
        <!-- SISI KIRI: KETERANGAN, ILUSTRASI, BRANDING -->
        <div class="col-lg-6">
            <div class="brand-section">
                <div class="logo-large">
                    <div class="logo-icon-large">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h1>BookStore<span style="font-weight:400">.</span></h1>
                    <div class="tagline">
                        Bergabunglah dengan ribuan pembaca setia. Nikmati pengalaman berbelanja buku yang nyaman, aman, dan penuh keuntungan.
                    </div>
                </div>

                <ul class="feature-list">
                    <li><i class="fas fa-user-plus"></i> <span>Registrasi mudah & cepat</span></li>
                    <li><i class="fas fa-tags"></i> <span>Diskon member hingga 20%</span></li>
                    <li><i class="fas fa-truck-fast"></i> <span>Gratis ongkir min belanja 100k</span></li>
                    <li><i class="fas fa-gem"></i> <span>Poin reward setiap transaksi</span></li>
                </ul>

                <div class="stats-badge">
                    <div class="stat-item">
                        <div class="stat-number">10K+</div>
                        <div class="stat-label">Buku Tersedia</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">2.5K+</div>
                        <div class="stat-label">Member Aktif</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">98%</div>
                        <div class="stat-label">Puas</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SISI KANAN: FORM REGISTRASI -->
        <div class="col-lg-6">
            <div class="form-section">
                <div class="form-header">
                    <h3>Daftar Akun Baru 🎉</h3>
                    <p>Isi data diri Anda untuk memulai petualangan literasi</p>
                </div>

                <!-- TAMPILAN PESAN ERROR ATAU SUKSES (PHP) -->
                <?php if(isset($_GET['error']) && !empty($_GET['error'])): ?>
                <div class="alert-modern">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span><?= htmlspecialchars(urldecode($_GET['error'])); ?></span>
                </div>
                <?php endif; ?>

                <?php if(isset($_GET['success']) && $_GET['success'] == '1'): ?>
                <div class="alert-modern alert-success-custom">
                    <i class="fas fa-check-circle"></i>
                    <span>Pendaftaran berhasil! Silakan login dengan akun Anda.</span>
                </div>
                <?php endif; ?>

                <!-- FORM REGISTER mengarah ke proses/register.php -->
                <form method="POST" action="../proses/register.php" id="registerForm">
                    <!-- Nama Lengkap -->
                    <div class="input-group-custom">
                        <label><i class="fas fa-user"></i> Nama Lengkap</label>
                        <input type="text" name="nama" class="input-custom" 
                               placeholder="Masukkan nama lengkap" required
                               value="<?= isset($_GET['nama']) ? htmlspecialchars($_GET['nama']) : '' ?>">
                    </div>

                    <!-- Email -->
                    <div class="input-group-custom">
                        <label><i class="fas fa-envelope"></i> Alamat Email</label>
                        <input type="email" name="email" class="input-custom" 
                               placeholder="contoh@email.com" required
                               value="<?= isset($_GET['email']) ? htmlspecialchars($_GET['email']) : '' ?>">
                    </div>

                    <!-- Password dengan toggle -->
                    <div class="input-group-custom">
                        <label><i class="fas fa-lock"></i> Kata Sandi</label>
                        <div class="password-wrapper">
                            <input type="password" name="password" class="input-custom" id="password" 
                                   placeholder="Minimal 6 karakter" required>
                            <i class="fas fa-eye toggle-password" id="togglePasswordIcon"></i>
                        </div>
                        <small class="help-text"><i class="fas fa-info-circle"></i> Gunakan kombinasi huruf, angka, dan simbol untuk keamanan</small>
                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="input-group-custom">
                        <label><i class="fas fa-check-circle"></i> Konfirmasi Sandi</label>
                        <div class="password-wrapper">
                            <input type="password" name="confirm_password" class="input-custom" id="confirm_password" 
                                   placeholder="Ulangi password" required>
                            <i class="fas fa-eye toggle-password" id="toggleConfirmIcon"></i>
                        </div>
                    </div>

                    <!-- Tombol Register -->
                    <button type="submit" class="btn-register">
                        <i class="fas fa-user-plus me-2"></i> Daftar Sekarang
                    </button>

                    <div class="divider">
                        <span>sudah punya akun?</span>
                    </div>

                    <div class="login-link">
                        <p><a href="login.php"><i class="fas fa-sign-in-alt"></i> Login disini</a></p>
                    </div>
                </form>

                <!-- informasi keuntungan tambahan -->
                <div style="margin-top: 20px; background: #f4f9f4; border-radius: 18px; padding: 12px 16px; font-size: 0.7rem; color: #5a7a5a; text-align: center;">
                    <i class="fas fa-gift"></i> Dengan mendaftar, Anda mendapatkan <strong>poin 100</strong> sebagai bonus selamat datang!
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Toggle password visibility untuk kedua field
    const togglePass = document.getElementById('togglePasswordIcon');
    const passwordField = document.getElementById('password');
    const toggleConfirm = document.getElementById('toggleConfirmIcon');
    const confirmField = document.getElementById('confirm_password');

    if (togglePass && passwordField) {
        togglePass.addEventListener('click', function () {
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    }

    if (toggleConfirm && confirmField) {
        toggleConfirm.addEventListener('click', function () {
            const type = confirmField.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmField.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    }

    // Validasi frontend: pastikan password dan konfirmasi sama sebelum submit
    const form = document.getElementById('registerForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirm = document.getElementById('confirm_password').value;
            if (password !== confirm) {
                e.preventDefault();
                alert('Password dan Konfirmasi Password tidak sama!');
            } else if (password.length < 6) {
                e.preventDefault();
                alert('Password minimal 6 karakter!');
            }
        });
    }
</script>

<!-- Optional: Bootstrap JS untuk interaksi -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>