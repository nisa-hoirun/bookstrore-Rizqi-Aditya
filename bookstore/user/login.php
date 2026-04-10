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
    <title>Login - BookStore | Dua Kolom Elegan</title>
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
        .login-container {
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

        /* sisi kanan - form login */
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

        .checkbox-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .checkbox-custom {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .checkbox-custom input {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: #2e7d32;
        }

        .checkbox-custom label {
            font-size: 0.8rem;
            color: #5a6a5a;
            cursor: pointer;
        }

        .forgot-link {
            font-size: 0.75rem;
            color: #2e7d32;
            text-decoration: none;
            font-weight: 500;
            transition: 0.2s;
        }

        .forgot-link:hover {
            text-decoration: underline;
            color: #1b5e20;
        }

        .btn-login {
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
            margin-bottom: 20px;
        }

        .btn-login:hover {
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

        .register-link {
            text-align: center;
        }

        .register-link p {
            font-size: 0.85rem;
            color: #7a8a7a;
        }

        .register-link a {
            color: #2e7d32;
            text-decoration: none;
            font-weight: 600;
            transition: 0.2s;
        }

        .register-link a:hover {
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
            .login-container {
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

<div class="login-container">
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
                        Temukan ribuan koleksi buku terbaik dari penulis ternama. 
                        Nikmati pengalaman berbelanja buku yang nyaman dan aman.
                    </div>
                </div>

                <ul class="feature-list">
                    <li><i class="fas fa-truck-fast"></i> <span>Gratis ongkir untuk member</span></li>
                    <li><i class="fas fa-percent"></i> <span>Diskon eksklusif setiap minggu</span></li>
                    <li><i class="fas fa-headset"></i> <span>Layanan pelanggan 24/7</span></li>
                    <li><i class="fas fa-gem"></i> <span>Akses early bird & pre-order</span></li>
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

        <!-- SISI KANAN: FORM LOGIN -->
        <div class="col-lg-6">
            <div class="form-section">
                <div class="form-header">
                    <h3>Selamat Datang Kembali 👋</h3>
                    <p>Masuk ke akun Anda untuk menjelajahi dunia literasi</p>
                </div>

                <!-- TAMPILAN PESAN ERROR ATAU SUKSES (PHP) -->
                <?php if(isset($_GET['error']) && !empty($_GET['error'])): ?>
                <div class="alert-modern">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span><?= htmlspecialchars(urldecode($_GET['error'])); ?></span>
                </div>
                <?php endif; ?>

                <?php if(isset($_GET['success']) && $_GET['success'] == 'register'): ?>
                <div class="alert-modern alert-success-custom">
                    <i class="fas fa-check-circle"></i>
                    <span>Pendaftaran berhasil! Silakan login dengan akun Anda.</span>
                </div>
                <?php endif; ?>

                <!-- FORM LOGIN mengarah ke proses/login.php -->
                <form method="POST" action="../proses/login.php" id="loginForm">
                    <!-- Email -->
                    <div class="input-group-custom">
                        <label><i class="fas fa-envelope"></i> Alamat Email</label>
                        <input type="email" name="email" class="input-custom" 
                               placeholder="admin@bookstore.com" required 
                               value="<?= isset($_COOKIE['remember_email']) ? htmlspecialchars($_COOKIE['remember_email']) : '' ?>">
                    </div>

                    <!-- Password dengan toggle -->
                    <div class="input-group-custom">
                        <label><i class="fas fa-lock"></i> Kata Sandi</label>
                        <div class="password-wrapper">
                            <input type="password" name="password" class="input-custom" id="password" 
                                   placeholder="Masukkan password" required>
                            <i class="fas fa-eye toggle-password" id="togglePasswordIcon"></i>
                        </div>
                    </div>

                    <!-- Remember Me & Lupa Password -->
                    <div class="checkbox-wrapper">
                        <div class="checkbox-custom">
                            <input type="checkbox" name="remember_me" id="remember" 
                                   <?= isset($_COOKIE['remember_email']) ? 'checked' : '' ?>>
                            <label for="remember">Ingat Saya</label>
                        </div>
                        <a href="forgot_password.php" class="forgot-link">Lupa Password?</a>
                    </div>

                    <!-- Tombol Login -->
                    <button type="submit" class="btn-login">
                        <i class="fas fa-arrow-right-to-bracket me-2"></i> Masuk Sekarang
                    </button>

                    <div class="divider">
                        <span>atau</span>
                    </div>

                    <div class="register-link">
                        <p>Belum memiliki akun? <a href="register.php">Daftar Sekarang</a></p>
                    </div>
                </form>

                <!-- informasi demo (opsional untuk kemudahan) -->
                <div style="margin-top: 28px; background: #f4f9f4; border-radius: 18px; padding: 12px 16px; font-size: 0.7rem; color: #5a7a5a; text-align: center;">
                    <i class="fas fa-flask"></i> Demo: <strong>admin@bookstore.com</strong> / <strong>admin123</strong> &nbsp;|&nbsp; 
                    <strong>user@bookstore.com</strong> / <strong>user123</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Toggle password visibility (modern)
    const toggleBtn = document.getElementById('togglePasswordIcon');
    const passwordField = document.getElementById('password');

    if (toggleBtn && passwordField) {
        toggleBtn.addEventListener('click', function () {
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    }

    // Optional: jika ingin menampilkan pesan error lebih halus (sudah ada dari server side)
    // enter key submit handled by default form behavior
</script>

<!-- Optional: Bootstrap JS untuk interaksi (tidak wajib) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>