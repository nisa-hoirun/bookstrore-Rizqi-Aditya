<?php
include "../config/koneksi.php";

$cari = isset($_GET['cari']) ? $_GET['cari'] : '';
$data = mysqli_query($conn, "SELECT buku.*, kategori.nama_kategori 
                              FROM buku 
                              LEFT JOIN kategori ON buku.kategori_id = kategori.id 
                              WHERE judul LIKE '%$cari%' 
                              ORDER BY buku.id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookStore - Toko Buku Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
        
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 50%, #dcfce7 100%);
            min-height: 100vh;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #e8f5e9;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #2e7d32, #4caf50);
            border-radius: 10px;
        }
        
        /* Navbar Elegant */
        .navbar-custom {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.05);
            padding: 15px 0;
            transition: all 0.3s ease;
            border-bottom: 1px solid rgba(46,125,50,0.1);
        }
        
        .navbar-brand {
            font-size: 1.6rem;
            font-weight: 700;
            color: #2e7d32 !important;
            letter-spacing: -0.3px;
        }
        
        .navbar-brand i {
            color: #4caf50;
            margin-right: 8px;
        }
        
        /* Search Bar Elegant */
        .search-wrapper {
            position: relative;
        }
        
        .search-input {
            border-radius: 50px;
            border: 1px solid #e0e0e0;
            padding: 10px 20px;
            width: 280px;
            background: #fafafa;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        
        .search-input:focus {
            outline: none;
            border-color: #4caf50;
            box-shadow: 0 0 0 3px rgba(76,175,80,0.1);
            background: white;
            width: 300px;
        }
        
        .search-btn {
            position: absolute;
            right: 5px;
            top: 50%;
            transform: translateY(-50%);
            background: #2e7d32;
            border: none;
            color: white;
            border-radius: 50px;
            padding: 6px 20px;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .search-btn:hover {
            background: #1b5e20;
        }
        
        /* Navbar Links */
        .nav-link-custom {
            background: #f1f8e9;
            border-radius: 50px;
            padding: 8px 22px;
            transition: all 0.3s ease;
            font-weight: 500;
            color: #2e7d32 !important;
            border: 1px solid #c8e6c9;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .nav-link-custom:hover {
            background: #e8f5e9;
            transform: translateY(-2px);
            border-color: #4caf50;
            color: #1b5e20 !important;
        }
        
        /* Cart Button */
        .cart-btn {
            background: #f1f8e9;
            border-radius: 50px;
            padding: 8px 22px;
            transition: all 0.3s ease;
            font-weight: 500;
            color: #2e7d32 !important;
            border: 1px solid #c8e6c9;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .cart-btn:hover {
            background: #e8f5e9;
            transform: translateY(-2px);
            border-color: #4caf50;
        }
        
        /* Hero Section - Soft Green */
        .hero-section {
            background: linear-gradient(135deg, #e8f5e9 0%, #ffffff 50%, #f1f8e9 100%);
            border-radius: 28px;
            padding: 50px 45px;
            margin-bottom: 50px;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(76,175,80,0.15);
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        }
        
        .hero-section::before {
            content: '📚';
            position: absolute;
            bottom: -20px;
            right: -20px;
            font-size: 180px;
            opacity: 0.05;
            pointer-events: none;
        }
        
        .hero-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1b5e20;
            margin-bottom: 16px;
        }
        
        .hero-text {
            color: #4a5568;
            font-size: 1rem;
            margin-bottom: 28px;
            line-height: 1.6;
        }
        
        .hero-badge {
            background: white;
            padding: 8px 20px;
            border-radius: 50px;
            color: #2e7d32;
            font-weight: 500;
            margin-right: 12px;
            margin-bottom: 10px;
            display: inline-block;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
            border: 1px solid #c8e6c9;
            font-size: 0.85rem;
        }
        
        /* Stat Card */
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 25px 30px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(0,0,0,0.03);
            border: 1px solid #e8f5e9;
        }
        
        .stat-number {
            font-size: 2.2rem;
            font-weight: 700;
            color: #2e7d32;
        }
        
        /* Section Header */
        .section-header h3 {
            color: #1b5e20;
            font-weight: 700;
            position: relative;
            display: inline-block;
        }
        
        .section-header h3:after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, #4caf50, #81c784);
            border-radius: 3px;
        }
        
        /* Book Card - Clean & Elegant */
        .book-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
            background: white;
            position: relative;
            box-shadow: 0 5px 15px rgba(0,0,0,0.03);
            border: 1px solid #e8f5e9;
        }
        
        .book-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 35px rgba(46,125,50,0.1);
            border-color: #c8e6c9;
        }
        
        .book-img-wrapper {
            position: relative;
            overflow: hidden;
            height: 260px;
            background: #f9fafb;
        }
        
        .book-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        
        .book-card:hover .book-img {
            transform: scale(1.05);
        }
        
        .img-placeholder {
            height: 260px;
            background: linear-gradient(135deg, #f0fdf4, #dcfce7);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .img-placeholder i {
            font-size: 4rem;
            color: #4caf50;
            opacity: 0.6;
        }
        
        .book-title {
            font-size: 1rem;
            font-weight: 600;
            color: #1a2e1a;
            margin-bottom: 8px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.45;
        }
        
        .book-category {
            font-size: 0.7rem;
            color: #4caf50;
            margin-bottom: 10px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .book-price {
            font-size: 1.2rem;
            font-weight: 700;
            color: #2e7d32;
            margin-bottom: 15px;
        }
        
        .btn-add-cart {
            background: #2e7d32;
            border: none;
            border-radius: 50px;
            padding: 10px;
            font-weight: 500;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            width: 100%;
            color: white;
        }
        
        .btn-add-cart:hover {
            background: #1b5e20;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(46,125,50,0.2);
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 70px 40px;
            background: white;
            border-radius: 24px;
            border: 1px solid #e8f5e9;
        }
        
        .empty-state i {
            font-size: 5rem;
            color: #c8e6c9;
            margin-bottom: 20px;
        }
        
        .empty-state h4 {
            color: #2e7d32;
            font-weight: 600;
        }
        
        /* Footer - Soft Green */
        .footer {
            background: linear-gradient(135deg, #1b5e20, #2e7d32);
            color: white;
            padding: 50px 0 25px;
            margin-top: 70px;
        }
        
        .footer h6 {
            font-weight: 600;
            margin-bottom: 20px;
            position: relative;
            display: inline-block;
        }
        
        .footer h6:after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 30px;
            height: 2px;
            background: #81c784;
        }
        
        .footer a {
            transition: all 0.3s ease;
            opacity: 0.8;
        }
        
        .footer a:hover {
            opacity: 1;
            transform: translateX(5px);
            color: #c8e6c9 !important;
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
        
        .fade-up {
            animation: fadeInUp 0.5s ease-out forwards;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-section {
                padding: 35px 25px;
            }
            .hero-title {
                font-size: 1.8rem;
            }
            .search-input {
                width: 180px;
            }
            .search-input:focus {
                width: 200px;
            }
            .cart-btn span, .nav-link-custom span {
                display: none;
            }
            .cart-btn, .nav-link-custom {
                padding: 8px 14px;
            }
        }
        
        @media (max-width: 576px) {
            .search-input {
                width: 140px;
                font-size: 0.8rem;
            }
            .search-btn {
                padding: 5px 12px;
                font-size: 0.7rem;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-custom fixed-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-book-open"></i> BookStore
        </a>
        
        <div class="d-flex align-items-center gap-3">
            <a href="cart.php" class="cart-btn">
                <i class="fas fa-shopping-cart"></i>
                <span>Keranjang</span>
            </a>

            <a href="kirim_pesan.php" class="nav-link-custom">
                <i class="fas fa-envelope"></i>
                <span>Hubungi Kami</span>
            </a>
            
            <div class="search-wrapper">
                <form method="GET" class="d-flex">
                    <input type="text" name="cari" class="search-input" 
                           placeholder="Cari buku..." value="<?= htmlspecialchars($cari); ?>">
                    <button class="search-btn" type="submit">
                        <i class="fas fa-search me-1"></i> Cari
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<!-- Spacer -->
<div style="height: 85px;"></div>

<div class="container mt-3">

    <!-- HERO SECTION -->
    <div class="hero-section fade-up">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="hero-title">
                    Selamat Datang di BookStore
                </h1>
                <p class="hero-text">
                    Temukan ribuan koleksi buku terbaik dari berbagai genre. 
                    Nikmati kemudahan berbelanja buku online dengan harga terbaik.
                </p>
                <div>
                    <span class="hero-badge">
                        <i class="fas fa-check-circle me-1"></i> Original 100%
                    </span>
                    <span class="hero-badge">
                        <i class="fas fa-truck me-1"></i> Bebas Ongkir*
                    </span>
                    <span class="hero-badge">
                        <i class="fas fa-shield-alt me-1"></i> Aman & Terpercaya
                    </span>
                </div>
            </div>
            <div class="col-lg-5 text-center mt-4 mt-lg-0">
                <div class="stat-card">
                    <i class="fas fa-book-open fa-2x mb-2" style="color: #4caf50;"></i>
                    <div class="stat-number">
                        <?= mysqli_num_rows(mysqli_query($conn, "SELECT * FROM buku")); ?>
                    </div>
                    <div class="text-muted mt-1 small">Total Koleksi Buku</div>
                    <hr class="my-3" style="width: 40px; margin: 10px auto; border-color: #c8e6c9;">
                    <div class="small text-muted">
                        <i class="fas fa-users me-1"></i> 5.000+ Member Aktif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap section-header">
        <div>
            <h3>
                <i class="fas fa-book me-2" style="color: #4caf50;"></i>Koleksi Buku
            </h3>
            <p class="text-muted mb-0 small">Pilih buku favoritmu, baca dan dapatkan wawasan baru</p>
        </div>
        <?php if(!empty($cari)){ ?>
            <div class="mt-2 mt-sm-0">
                <span class="badge" style="background: #e8f5e9; color: #2e7d32; padding: 8px 16px;">
                    <i class="fas fa-search me-1"></i> "<?= htmlspecialchars($cari); ?>"
                </span>
            </div>
        <?php } ?>
    </div>

    <!-- BOOK LIST -->
    <div class="row g-4">
        <?php if(mysqli_num_rows($data) > 0){ ?>
            <?php 
            $delay = 0;
            while($b = mysqli_fetch_assoc($data)){ 
                $delay += 0.05;
            ?>
            <div class="col-md-3 col-sm-6 fade-up" style="animation-delay: <?= $delay; ?>s;">
                <div class="book-card">
                    <div class="book-img-wrapper">
                        <?php if(!empty($b['gambar'])){ ?>
                            <img src="../upload/<?= $b['gambar']; ?>" 
                                 class="book-img w-100"
                                 alt="<?= htmlspecialchars($b['judul']); ?>">
                        <?php } else { ?>
                            <div class="img-placeholder">
                                <i class="fas fa-book"></i>
                            </div>
                        <?php } ?>
                    </div>

                    <div class="card-body p-3">
                        <h6 class="book-title"><?= htmlspecialchars($b['judul']); ?></h6>
                        
                        <?php if(!empty($b['nama_kategori'])){ ?>
                            <div class="book-category">
                                <i class="fas fa-tag me-1"></i>
                                <?= htmlspecialchars($b['nama_kategori']); ?>
                            </div>
                        <?php } ?>
                        
                        <div class="book-price">
                            Rp <?= number_format($b['harga'],0,',','.'); ?>
                        </div>
                        
                        <a href="../proses/cart.php?id=<?= $b['id']; ?>" 
                           class="btn-add-cart text-decoration-none d-block text-center">
                            <i class="fas fa-shopping-cart me-2"></i>Tambahkan
                        </a>
                    </div>
                </div>
            </div>
            <?php } ?>
        <?php } else { ?>
            <div class="col-12">
                <div class="empty-state">
                    <i class="fas fa-search"></i>
                    <h4>Buku Tidak Ditemukan</h4>
                    <p class="text-muted mb-4">Maaf, buku dengan kata kunci <strong>"<?= htmlspecialchars($cari); ?>"</strong> tidak tersedia</p>
                    <a href="index.php" class="btn" style="background: #2e7d32; border: none; border-radius: 50px; padding: 10px 30px; color: white;">
                        <i class="fas fa-arrow-left me-2"></i>Lihat Semua Buku
                    </a>
                </div>
            </div>
        <?php } ?>
    </div>

</div>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4 mb-lg-0">
                <h5 style="font-weight: 700; font-size: 1.3rem;">
                    <i class="fas fa-book-open me-2"></i>BookStore
                </h5>
                <p class="opacity-75 mt-3 small" style="line-height: 1.7;">
                    Toko buku online terpercaya yang menyediakan berbagai koleksi buku terbaik dari penerbit ternama dengan harga terjangkau.
                </p>
            </div>
            <div class="col-lg-2 mb-4 mb-lg-0">
                <h6>Tautan</h6>
                <ul class="list-unstyled opacity-75 small" style="line-height: 2;">
                    <li><a href="index.php" class="text-white text-decoration-none">Beranda</a></li>
                    <li><a href="cart.php" class="text-white text-decoration-none">Keranjang</a></li>
                    <li><a href="kirim_pesan.php" class="text-white text-decoration-none">Hubungi Kami</a></li>
                </ul>
            </div>
            <div class="col-lg-3 mb-4 mb-lg-0">
                <h6>Bantuan</h6>
                <ul class="list-unstyled opacity-75 small" style="line-height: 2;">
                    <li><a href="#" class="text-white text-decoration-none">Pembayaran</a></li>
                    <li><a href="#" class="text-white text-decoration-none">Pengiriman</a></li>
                    <li><a href="#" class="text-white text-decoration-none">FAQ</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6>Kontak</h6>
                <ul class="list-unstyled opacity-75 small" style="line-height: 2;">
                    <li><i class="fas fa-envelope me-2"></i> info@bookstore.com</li>
                    <li><i class="fas fa-phone me-2"></i> (021) 1234-5678</li>
                </ul>
                <div class="d-flex gap-3 mt-3">
                    <a href="#" class="text-white opacity-75"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-white opacity-75"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-white opacity-75"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
        </div>
        <hr class="opacity-25 my-4">
        <div class="text-center opacity-75 small">
            © <?= date('Y'); ?> BookStore | All Rights Reserved
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>