<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookStore - Toko Buku Online Terpercaya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
        
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .fade-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        
        .float-animation {
            animation: float 3s ease-in-out infinite;
        }
        
        /* Custom Navbar */
        .navbar-custom {
            background: linear-gradient(135deg, #1b5e20, #2e7d32);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            letter-spacing: 1px;
        }
        
        .btn-outline-light-custom {
            border: 2px solid white;
            background: transparent;
            color: white;
            transition: all 0.3s ease;
        }
        
        .btn-outline-light-custom:hover {
            background: white;
            color: #1b5e20;
            transform: translateY(-2px);
        }
        
        .btn-warning-custom {
            background: linear-gradient(135deg, #ff9800, #f57c00);
            border: none;
            color: white;
            transition: all 0.3s ease;
        }
        
        .btn-warning-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255,152,0,0.4);
        }
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #e8f5e9 0%, #ffffff 50%, #c8e6c9 100%);
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }
        
        .hero-title {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(135deg, #1b5e20, #4caf50);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .btn-primary-custom {
            background: linear-gradient(135deg, #43a047, #1b5e20);
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(67,160,71,0.3);
        }
        
        .btn-outline-custom {
            border: 2px solid #2e7d32;
            color: #2e7d32;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-outline-custom:hover {
            background: linear-gradient(135deg, #2e7d32, #1b5e20);
            color: white;
            transform: translateY(-3px);
        }
        
        /* Feature Cards */
        .feature-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2rem;
            color: #2e7d32;
        }
        
        /* About Section */
        .about-section {
            background: white;
            padding: 70px 0;
        }
        
        .about-img {
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: #1b5e20;
        }
        
        /* Team Section */
        .team-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        
        .team-card:hover {
            transform: translateY(-10px);
        }
        
        .team-avatar {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 3rem;
            color: #2e7d32;
        }
        
        /* Testimonial */
        .testimonial-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            position: relative;
        }
        
        .testimonial-card::before {
            content: '"';
            position: absolute;
            top: -20px;
            left: 20px;
            font-size: 5rem;
            color: #c8e6c9;
            font-family: serif;
        }
        
        /* Footer */
        .footer {
            background: linear-gradient(135deg, #1b5e20, #2e7d32);
            color: white;
            padding: 50px 0 20px;
        }
        
        .social-icon {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0 5px;
            transition: all 0.3s ease;
        }
        
        .social-icon:hover {
            background: white;
            color: #1b5e20 !important;
            transform: translateY(-3px);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2rem;
            }
            .hero-section {
                padding: 50px 0;
            }
        }
    </style>
</head>

<body style="background: #f8f9fa;">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-custom px-4 py-3">
    <div class="container">
        <a class="navbar-brand text-white fw-bold" href="#">
            <i class="fas fa-book-open me-2"></i>BookStore
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link text-white" href="#home">Beranda</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="#about">Tentang</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="#features">Fitur</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="#team">Tim</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="#testimonials">Testimoni</a></li>
            </ul>
            <div class="ms-lg-3 mt-3 mt-lg-0">
                <a href="user/login.php" class="btn btn-outline-light-custom me-2 px-3">
                    <i class="fas fa-sign-in-alt me-1"></i>Login
                </a>
                <a href="user/register.php" class="btn btn-warning-custom px-3">
                    <i class="fas fa-user-plus me-1"></i>Register
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- HERO SECTION -->
<section class="hero-section" id="home">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 fade-up">
                <h1 class="hero-title mb-4">
                    Temukan Buku Favoritmu 📖
                </h1>
                <p class="text-muted mb-4" style="font-size: 1.1rem;">
                    Jelajahi berbagai koleksi buku terbaik mulai dari novel, fiksi, 
                    nonfiksi hingga cerpen hanya di BookStore. Nikmati kemudahan berbelanja 
                    buku dengan harga terbaik!
                </p>
                <div class="d-flex gap-3">
                    <a href="user/login.php" class="btn btn-primary-custom">
                        <i class="fas fa-shopping-bag me-2"></i>Mulai Belanja
                    </a>
                    <a href="#about" class="btn btn-outline-custom">
                        <i class="fas fa-info-circle me-2"></i>Pelajari Lebih
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center fade-up" style="animation-delay: 0.2s;">
                <img src="https://cdn-icons-png.flaticon.com/512/29/29302.png"
                     class="float-animation" style="max-width: 350px;">
            </div>
        </div>
    </div>
</section>

<!-- STATISTIK -->
<section class="container mt-5">
    <div class="row text-center g-4">
        <div class="col-md-3 col-6">
            <div class="stat-number">5000+</div>
            <p class="text-muted">Buku Tersedia</p>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-number">1000+</div>
            <p class="text-muted">Pelanggan Puas</p>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-number">50+</div>
            <p class="text-muted">Kategori Buku</p>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-number">24/7</div>
            <p class="text-muted">Layanan Pelanggan</p>
        </div>
    </div>
</section>

<!-- ABOUT US SECTION -->
<section class="about-section" id="about">
    <div class="container">
        <div class="text-center mb-5">
            <h2 style="color: #1b5e20; font-weight: 700;">
                <i class="fas fa-store me-2"></i>Tentang BookStore
            </h2>
            <p class="text-muted">Toko Buku Online Terpercaya Sejak 2024</p>
        </div>
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="https://img.freepik.com/free-photo/books-arrangement-with-copy-space_23-2148864355.jpg" 
                     alt="BookStore" class="img-fluid about-img">
            </div>
            <div class="col-lg-6">
                <h3 style="color: #2e7d32; font-weight: 600;">Siapa Kami?</h3>
                <p class="text-muted" style="text-align: justify;">
                    BookStore adalah platform toko buku online yang hadir untuk memenuhi kebutuhan 
                    literasi masyarakat Indonesia. Kami menyediakan berbagai macam koleksi buku 
                    dari berbagai penerbit ternama dengan harga yang terjangkau.
                </p>
                <p class="text-muted" style="text-align: justify;">
                    Didirikan pada tahun 2024, BookStore berkomitmen untuk memberikan pengalaman 
                    berbelanja buku yang mudah, nyaman, dan aman. Kami percaya bahwa membaca adalah 
                    jendela dunia, dan kami ingin memudahkan setiap orang untuk mengakses berbagai 
                    ilmu pengetahuan melalui buku.
                </p>
                <div class="row mt-4">
                    <div class="col-6">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-check-circle" style="color: #4caf50; font-size: 1.5rem;"></i>
                            <span class="ms-2">Buku Original 100%</span>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-check-circle" style="color: #4caf50; font-size: 1.5rem;"></i>
                            <span class="ms-2">Pengiriman Cepat</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-check-circle" style="color: #4caf50; font-size: 1.5rem;"></i>
                            <span class="ms-2">Garansi Tukar</span>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-check-circle" style="color: #4caf50; font-size: 1.5rem;"></i>
                            <span class="ms-2">Customer Service Ramah</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- VISI MISI -->
<section class="container mt-5">
    <div class="row g-4">
        <div class="col-md-6">
            <div class="feature-card" style="height: 100%;">
                <div class="feature-icon mx-auto mb-3">
                    <i class="fas fa-eye"></i>
                </div>
                <h4 style="color: #1b5e20;">Visi</h4>
                <p class="text-muted">
                    Menjadi toko buku online terdepan di Indonesia yang mendorong minat baca 
                    masyarakat dan menyediakan akses mudah ke berbagai literatur berkualitas.
                </p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="feature-card" style="height: 100%;">
                <div class="feature-icon mx-auto mb-3">
                    <i class="fas fa-bullseye"></i>
                </div>
                <h4 style="color: #1b5e20;">Misi</h4>
                <ul class="text-muted text-start">
                    <li>Menyediakan koleksi buku terlengkap dengan harga terbaik</li>
                    <li>Memberikan pelayanan terbaik untuk kepuasan pelanggan</li>
                    <li>Mendukung program literasi nasional</li>
                    <li>Berkolaborasi dengan penerbit dan penulis lokal</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- FEATURES SECTION -->
<section class="container mt-5" id="features">
    <div class="text-center mb-5">
        <h2 style="color: #1b5e20; font-weight: 700;">
            <i class="fas fa-star me-2"></i>Kenapa Memilih BookStore?
        </h2>
        <p class="text-muted">Nikmati berbagai keuntungan berbelanja di BookStore</p>
    </div>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-book"></i>
                </div>
                <h4>📚 Banyak Pilihan</h4>
                <p class="text-muted">Lebih dari 5000 buku dari berbagai kategori tersedia</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-credit-card"></i>
                </div>
                <h4>💳 Pembayaran Mudah</h4>
                <p class="text-muted">COD, Transfer Bank, QRIS, dan berbagai metode pembayaran</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-truck"></i>
                </div>
                <h4>🚚 Pengiriman Cepat</h4>
                <p class="text-muted">Pesanan diproses dan dikirim dengan cepat ke seluruh Indonesia</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h4>🔒 Keamanan Terjamin</h4>
                <p class="text-muted">Data dan transaksi Anda aman bersama kami</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-gift"></i>
                </div>
                <h4>🎁 Promo Menarik</h4>
                <p class="text-muted">Dapatkan diskon dan voucher belanja setiap minggunya</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h4>💬 Customer Support</h4>
                <p class="text-muted">Layanan pelanggan siap membantu Anda 24/7</p>
            </div>
        </div>
    </div>
</section>

<!-- TEAM SECTION -->
<section class="about-section mt-5" id="team">
    <div class="container">
        <div class="text-center mb-5">
            <h2 style="color: #1b5e20; font-weight: 700;">
                <i class="fas fa-users me-2"></i>Tim Kami
            </h2>
            <p class="text-muted">Profesional yang berdedikasi untuk pelayanan terbaik</p>
        </div>
        <div class="row g-4">
            <div class="col-md-3 col-sm-6">
                <div class="team-card">
                    <div class="team-avatar mx-auto">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <h5>Ahmad Fauzi</h5>
                    <p class="text-muted small">Founder & CEO</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="team-card">
                    <div class="team-avatar mx-auto">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <h5>Siti Rahma</h5>
                    <p class="text-muted small">Head of Operations</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="team-card">
                    <div class="team-avatar mx-auto">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <h5>Budi Santoso</h5>
                    <p class="text-muted small">Marketing Manager</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="team-card">
                    <div class="team-avatar mx-auto">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <h5>Dewi Lestari</h5>
                    <p class="text-muted small">Customer Support Lead</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TESTIMONIAL SECTION -->
<section class="container mt-5 mb-5" id="testimonials">
    <div class="text-center mb-5">
        <h2 style="color: #1b5e20; font-weight: 700;">
            <i class="fas fa-comment-dots me-2"></i>Apa Kata Pelanggan?
        </h2>
        <p class="text-muted">Pengalaman mereka berbelanja di BookStore</p>
    </div>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="testimonial-card">
                <p class="text-muted fst-italic">
                    "Pelayanan sangat cepat, buku yang saya pesan sampai dalam kondisi 
                    baik dan original. Recommended banget!"
                </p>
                <div class="d-flex align-items-center mt-3">
                    <div class="rounded-circle me-2 d-flex align-items-center justify-content-center" 
                         style="width: 50px; height: 50px; background: #e8f5e9;">
                        <i class="fas fa-user" style="color: #2e7d32;"></i>
                    </div>
                    <div>
                        <strong>Rina W.</strong>
                        <div class="text-warning small">★★★★★</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="testimonial-card">
                <p class="text-muted fst-italic">
                    "Koleksi bukunya lengkap, harganya juga bersaing. Proses checkout 
                    mudah dan cepat. Puas!"
                </p>
                <div class="d-flex align-items-center mt-3">
                    <div class="rounded-circle me-2 d-flex align-items-center justify-content-center" 
                         style="width: 50px; height: 50px; background: #e8f5e9;">
                        <i class="fas fa-user" style="color: #2e7d32;"></i>
                    </div>
                    <div>
                        <strong>Andi P.</strong>
                        <div class="text-warning small">★★★★★</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="testimonial-card">
                <p class="text-muted fst-italic">
                    "Customer service-nya ramah dan responsif. Pengiriman juga cepat. 
                    Pasti akan belanja lagi!"
                </p>
                <div class="d-flex align-items-center mt-3">
                    <div class="rounded-circle me-2 d-flex align-items-center justify-content-center" 
                         style="width: 50px; height: 50px; background: #e8f5e9;">
                        <i class="fas fa-user" style="color: #2e7d32;"></i>
                    </div>
                    <div>
                        <strong>Maya S.</strong>
                        <div class="text-warning small">★★★★★</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section class="container mt-5 mb-5">
    <div class="card border-0 shadow-lg" style="border-radius: 20px; background: linear-gradient(135deg, #1b5e20, #2e7d32);">
        <div class="card-body text-center p-5">
            <h3 class="text-white mb-3">Siap Menemukan Buku Favoritmu?</h3>
            <p class="text-white opacity-75 mb-4">Bergabunglah dengan ribuan pembaca lainnya di BookStore</p>
            <a href="user/register.php" class="btn btn-light btn-lg px-5" style="border-radius: 30px; color: #1b5e20; font-weight: 600;">
                <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
            </a>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4 mb-md-0">
                <h5><i class="fas fa-book-open me-2"></i>BookStore</h5>
                <p class="opacity-75 small">Toko buku online terpercaya yang menyediakan berbagai koleksi buku terbaik dengan harga terjangkau.</p>
                <div class="mt-3">
                    <a href="#" class="social-icon text-white"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon text-white"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon text-white"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-icon text-white"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="col-md-2 mb-4 mb-md-0">
                <h6 class="fw-bold">Tautan</h6>
                <ul class="list-unstyled opacity-75 small">
                    <li><a href="#home" class="text-white text-decoration-none">Beranda</a></li>
                    <li><a href="#about" class="text-white text-decoration-none">Tentang</a></li>
                    <li><a href="#features" class="text-white text-decoration-none">Fitur</a></li>
                    <li><a href="#team" class="text-white text-decoration-none">Tim</a></li>
                </ul>
            </div>
            <div class="col-md-3 mb-4 mb-md-0">
                <h6 class="fw-bold">Kontak</h6>
                <ul class="list-unstyled opacity-75 small">
                    <li><i class="fas fa-envelope me-2"></i> info@bookstore.com</li>
                    <li><i class="fas fa-phone me-2"></i> (021) 1234-5678</li>
                    <li><i class="fas fa-map-marker-alt me-2"></i> Jakarta, Indonesia</li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6 class="fw-bold">Jam Operasional</h6>
                <ul class="list-unstyled opacity-75 small">
                    <li>Senin - Jumat: 08:00 - 20:00</li>
                    <li>Sabtu: 09:00 - 17:00</li>
                    <li>Minggu: Tutup</li>
                </ul>
            </div>
        </div>
        <hr class="opacity-25 mt-4">
        <div class="text-center opacity-75 small">
            © <?= date('Y'); ?> BookStore | All Rights Reserved
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>