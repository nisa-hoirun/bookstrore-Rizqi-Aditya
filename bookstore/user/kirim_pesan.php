<?php
include "../config/koneksi.php";

$success = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subjek = mysqli_real_escape_string($conn, $_POST['subjek']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);
    
    $query = "INSERT INTO pesan (nama, email, subjek, pesan, status, tanggal_kirim) 
              VALUES ('$nama', '$email', '$subjek', '$pesan', 'belum_dibaca', NOW())";
    
    if(mysqli_query($conn, $query)) {
        $success = "Pesan berhasil dikirim! Admin akan segera merespon.";
    } else {
        $error = "Gagal mengirim pesan. Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami - BookStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        
        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 50%, #dcfce7 100%);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }
        
        /* Background decorative elements */
        body::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(76,175,80,0.08) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        
        body::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(46,125,50,0.05) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        
        /* Navbar */
        .navbar-custom {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.03);
            padding: 15px 0;
            border-bottom: 1px solid rgba(46,125,50,0.08);
        }
        
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #1b5e20, #2e7d32);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .navbar-brand i {
            background: none;
            -webkit-text-fill-color: #4caf50;
            margin-right: 8px;
        }
        
        /* Hero Section */
        .hero-contact {
            background: linear-gradient(135deg, #e8f5e9, #ffffff, #f1f8e9);
            border-radius: 32px;
            padding: 40px;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(76,175,80,0.15);
        }
        
        .hero-contact::before {
            content: '💬';
            position: absolute;
            bottom: -30px;
            right: -30px;
            font-size: 150px;
            opacity: 0.05;
            pointer-events: none;
        }
        
        .hero-title {
            font-size: 2.2rem;
            font-weight: 800;
            background: linear-gradient(135deg, #1b5e20, #2e7d32);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 15px;
        }
        
        /* Main Container */
        .contact-wrapper {
            max-width: 1200px;
            margin: 100px auto 50px;
            padding: 0 20px;
        }
        
        /* Contact Card */
        .contact-card {
            background: white;
            border-radius: 32px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            border: 1px solid rgba(76,175,80,0.12);
            transition: all 0.3s ease;
        }
        
        /* Info Side */
        .info-side {
            background: linear-gradient(135deg, #1b5e20, #2e7d32);
            padding: 40px;
            height: 100%;
            position: relative;
            overflow: hidden;
        }
        
        .info-side::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
            pointer-events: none;
        }
        
        .info-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: white;
            margin-bottom: 20px;
        }
        
        .info-desc {
            color: rgba(255,255,255,0.85);
            line-height: 1.6;
            margin-bottom: 30px;
        }
        
        .info-item {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            padding: 12px;
            background: rgba(255,255,255,0.1);
            border-radius: 16px;
            transition: all 0.3s ease;
        }
        
        .info-item:hover {
            background: rgba(255,255,255,0.2);
            transform: translateX(5px);
        }
        
        .info-icon {
            width: 45px;
            height: 45px;
            background: rgba(255,255,255,0.2);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .info-icon i {
            font-size: 1.3rem;
            color: white;
        }
        
        .info-text h6 {
            color: white;
            font-weight: 600;
            margin-bottom: 4px;
        }
        
        .info-text p {
            color: rgba(255,255,255,0.7);
            font-size: 0.8rem;
            margin-bottom: 0;
        }
        
        /* Social Icons */
        .social-icons {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }
        
        .social-icon {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.15);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            color: white;
            text-decoration: none;
        }
        
        .social-icon:hover {
            background: #ffd700;
            transform: translateY(-3px);
            color: #1b5e20;
        }
        
        /* Form Side */
        .form-side {
            padding: 40px;
        }
        
        .form-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1b5e20;
            margin-bottom: 8px;
        }
        
        .form-subtitle {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 25px;
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            font-weight: 600;
            color: #2e7d32;
            margin-bottom: 8px;
            font-size: 0.85rem;
        }
        
        .form-control-custom, .form-select-custom {
            width: 100%;
            padding: 12px 18px;
            border: 2px solid #e8f5e9;
            border-radius: 14px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            background: #fafafa;
        }
        
        .form-control-custom:focus, .form-select-custom:focus {
            outline: none;
            border-color: #4caf50;
            background: white;
            box-shadow: 0 0 0 3px rgba(76,175,80,0.1);
        }
        
        textarea.form-control-custom {
            resize: none;
        }
        
        .btn-send {
            background: linear-gradient(135deg, #2e7d32, #4caf50);
            border: none;
            border-radius: 14px;
            padding: 14px;
            font-weight: 700;
            font-size: 1rem;
            width: 100%;
            color: white;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-send::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255,255,255,0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        
        .btn-send:hover::before {
            width: 300px;
            height: 300px;
        }
        
        .btn-send:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(46,125,50,0.3);
        }
        
        /* Success Animation */
        .success-card {
            text-align: center;
            padding: 40px;
        }
        
        .success-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #4caf50, #2e7d32);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            animation: scaleIn 0.5s ease;
        }
        
        .success-icon i {
            font-size: 2.5rem;
            color: white;
        }
        
        @keyframes scaleIn {
            from {
                transform: scale(0);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }
        
        .success-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1b5e20;
            margin-bottom: 10px;
        }
        
        /* Footer */
        .footer {
            background: linear-gradient(135deg, #0d4715, #1b5e20, #2e7d32);
            color: white;
            padding: 30px 0 20px;
            margin-top: 60px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .contact-wrapper {
                margin: 80px 15px 30px;
            }
            .info-side, .form-side {
                padding: 25px;
            }
            .hero-title {
                font-size: 1.5rem;
            }
            .hero-contact {
                padding: 25px;
            }
        }
        
        @media (max-width: 576px) {
            .info-item {
                padding: 8px;
            }
            .info-icon {
                width: 35px;
                height: 35px;
            }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar-custom fixed-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-book-open"></i> BookStore
        </a>
        <a href="index.php" class="btn btn-outline-success rounded-pill px-4">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>
</nav>

<div class="contact-wrapper">
    <!-- Hero Section -->
    <div class="hero-contact">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="hero-title">
                    <i class="fas fa-headset me-2" style="color: #4caf50;"></i>
                    Ada yang bisa kami bantu?
                </h1>
                <p class="text-muted mb-0">
                    Tim customer service kami siap membantu Anda 24/7. 
                    Isi form di bawah atau hubungi kami melalui kontak yang tersedia.
                </p>
            </div>
            <div class="col-lg-4 text-center mt-3 mt-lg-0">
                <div class="d-flex justify-content-center gap-2">
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                        <i class="fas fa-check-circle me-1"></i> Respon Cepat
                    </span>
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                        <i class="fas fa-shield-alt me-1"></i> Terpercaya
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Contact Card -->
    <div class="contact-card">
        <div class="row g-0">
            <!-- Left Side - Info -->
            <div class="col-lg-5">
                <div class="info-side">
                    <h3 class="info-title">
                        <i class="fas fa-envelope me-2"></i>Hubungi Kami
                    </h3>
                    <p class="info-desc">
                        Kami akan merespon pesan Anda dalam waktu 1x24 jam. 
                        Untuk pertanyaan mendesak, silakan hubungi nomor WhatsApp kami.
                    </p>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="info-text">
                            <h6>Alamat</h6>
                            <p>Jl. Buku Indah No. 123, Jakarta Selatan</p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div class="info-text">
                            <h6>Telepon</h6>
                            <p>(021) 1234-5678 | 0812-3456-7890</p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="info-text">
                            <h6>Email</h6>
                            <p>info@bookstore.com | cs@bookstore.com</p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="info-text">
                            <h6>Jam Operasional</h6>
                            <p>Senin - Jumat: 08:00 - 20:00<br>Sabtu - Minggu: 09:00 - 17:00</p>
                        </div>
                    </div>
                    
                    <div class="social-icons">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
            
            <!-- Right Side - Form -->
            <div class="col-lg-7">
                <div class="form-side">
                    <?php if($success): ?>
                        <div class="success-card">
                            <div class="success-icon">
                                <i class="fas fa-check"></i>
                            </div>
                            <h3 class="success-title">Pesan Terkirim!</h3>
                            <p class="text-muted"><?= $success ?></p>
                            <a href="index.php" class="btn btn-success rounded-pill px-4 mt-3">
                                <i class="fas fa-home me-2"></i>Kembali ke Beranda
                            </a>
                        </div>
                    <?php else: ?>
                        <?php if($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i> <?= $error ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <div>
                            <h4 class="form-title">
                                <i class="fas fa-paper-plane me-2" style="color: #4caf50;"></i>
                                Kirim Pesan
                            </h4>
                            <p class="form-subtitle">Isi form di bawah untuk mengirim pesan ke admin</p>
                        </div>
                        
                        <form method="POST">
                            <div class="form-group">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama" class="form-control-custom" placeholder="Masukkan nama lengkap Anda" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control-custom" placeholder="Masukkan email aktif Anda" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Subjek <span class="text-danger">*</span></label>
                                <select name="subjek" class="form-select-custom" required>
                                    <option value="">Pilih subjek pesan</option>
                                    <option value="Pertanyaan Produk">📖 Pertanyaan Produk</option>
                                    <option value="Pemesanan">🛒 Pemesanan</option>
                                    <option value="Pengiriman">🚚 Pengiriman</option>
                                    <option value="Pembayaran">💰 Pembayaran</option>
                                    <option value="Komplain">⚠️ Komplain</option>
                                    <option value="Kerjasama">🤝 Kerjasama</option>
                                    <option value="Lainnya">📝 Lainnya</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Pesan <span class="text-danger">*</span></label>
                                <textarea name="pesan" class="form-control-custom" rows="5" 
                                          placeholder="Tulis pesan Anda dengan jelas..." required></textarea>
                            </div>
                            
                            <button type="submit" class="btn-send">
                                <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                            </button>
                        </form>
                        
                        <div class="mt-4 p-3 bg-light rounded-3 text-center">
                            <i class="fas fa-lock me-2 text-success"></i>
                            <small class="text-muted">Pesan Anda aman dan akan dibalas melalui email</small>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-3 mb-lg-0">
                <h5 style="font-weight: 700;">
                    <i class="fas fa-book-open me-2"></i>BookStore
                </h5>
                <p class="opacity-75 small mt-2">Toko buku online terpercaya sejak 2024</p>
            </div>
            <div class="col-lg-6 text-lg-end">
                <p class="small opacity-75 mb-0">© <?= date('Y'); ?> BookStore | All Rights Reserved</p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>