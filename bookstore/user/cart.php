<?php
session_start();
include "../config/koneksi.php";

$user_id = $_SESSION['user']['id'];

// ================= TAMBAH QTY =================
if(isset($_GET['plus'])){
    mysqli_query($conn, "UPDATE cart SET qty = qty + 1 WHERE id='$_GET[plus]'");
    header("Location: cart.php");
}

// ================= KURANG QTY =================
if(isset($_GET['minus'])){
    mysqli_query($conn, "UPDATE cart SET qty = qty - 1 WHERE id='$_GET[minus]' AND qty > 1");
    header("Location: cart.php");
}

// ================= HAPUS =================
if(isset($_GET['hapus'])){
    mysqli_query($conn, "DELETE FROM cart WHERE id='$_GET[hapus]'");
    header("Location: cart.php");
}

// ================= AMBIL DATA =================
$data = mysqli_query($conn, "
    SELECT cart.id, buku.judul, buku.harga, buku.gambar, cart.qty 
    FROM cart 
    JOIN buku ON cart.buku_id = buku.id
    WHERE cart.user_id='$user_id'
");

$total = 0;
$item_count = mysqli_num_rows($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Keranjang Saya - BookStore</title>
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
            background: linear-gradient(135deg, #e8f5e9 0%, #ffffff 100%);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 5px;
        }
        
        ::-webkit-scrollbar-track {
            background: #e8f5e9;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #4caf50;
            border-radius: 10px;
        }
        
        /* Header Premium */
        .header-premium {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            padding: 18px 24px;
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 1px solid rgba(46,125,50,0.1);
        }
        
        .back-btn {
            width: 40px;
            height: 40px;
            background: #f0f7f0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: #2e7d32;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .back-btn:hover {
            background: #2e7d32;
            color: white;
            transform: translateX(-3px);
        }
        
        .cart-badge {
            background: linear-gradient(135deg, #ff5722, #f44336);
            color: white;
            font-size: 0.7rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 30px;
            margin-left: 8px;
        }
        
        /* Cart Item Card */
        .cart-item {
            background: white;
            border-radius: 24px;
            margin-bottom: 16px;
            padding: 20px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(46,125,50,0.08);
            position: relative;
            overflow: hidden;
        }
        
        .cart-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(135deg, #4caf50, #2e7d32);
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .cart-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(46,125,50,0.12);
            border-color: transparent;
        }
        
        .cart-item:hover::before {
            opacity: 1;
        }
        
        .product-img-wrapper {
            width: 90px;
            height: 90px;
            border-radius: 18px;
            overflow: hidden;
            background: linear-gradient(135deg, #f5f7f5, #e8f5e9);
        }
        
        .product-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s;
        }
        
        .cart-item:hover .product-img {
            transform: scale(1.08);
        }
        
        .product-title {
            font-size: 1rem;
            font-weight: 700;
            color: #1a2e1a;
            margin-bottom: 6px;
            line-height: 1.4;
        }
        
        .product-price {
            font-size: 0.85rem;
            font-weight: 600;
            color: #9e9e9e;
            text-decoration: line-through;
            display: inline-block;
        }
        
        .product-price-final {
            font-size: 1rem;
            font-weight: 800;
            color: #2e7d32;
            display: inline-block;
            margin-left: 8px;
        }
        
        /* Quantity Control Premium */
        .qty-control-premium {
            background: #f5f7f5;
            border-radius: 40px;
            padding: 4px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .qty-btn-premium {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.2s;
            background: white;
            color: #2e7d32;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }
        
        .qty-btn-premium.minus:hover {
            background: #ffebee;
            color: #f44336;
        }
        
        .qty-btn-premium.plus:hover {
            background: #e8f5e9;
            color: #2e7d32;
            transform: scale(1.05);
        }
        
        .qty-number-premium {
            font-weight: 700;
            font-size: 1rem;
            min-width: 30px;
            text-align: center;
            color: #1a2e1a;
        }
        
        .subtotal-premium {
            font-size: 1.1rem;
            font-weight: 800;
            color: #2e7d32;
        }
        
        .delete-btn-premium {
            width: 38px;
            height: 38px;
            background: #fff5f5;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: #f44336;
            transition: all 0.2s;
        }
        
        .delete-btn-premium:hover {
            background: #f44336;
            color: white;
            transform: scale(1.05);
        }
        
        /* Summary Section Premium */
        .summary-premium {
            background: white;
            border-radius: 28px;
            margin: 20px;
            padding: 20px;
            box-shadow: 0 -4px 20px rgba(0,0,0,0.05);
            border: 1px solid rgba(46,125,50,0.1);
            backdrop-filter: blur(10px);
        }
        
        .summary-title {
            font-size: 0.85rem;
            font-weight: 500;
            color: #9e9e9e;
            letter-spacing: 0.5px;
        }
        
        .summary-value {
            font-size: 1.4rem;
            font-weight: 800;
            color: #2e7d32;
        }
        
        .btn-checkout-premium {
            background: linear-gradient(135deg, #2e7d32, #4caf50);
            border: none;
            border-radius: 50px;
            padding: 14px 28px;
            font-weight: 700;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
            color: white;
            transition: all 0.3s;
            box-shadow: 0 4px 14px rgba(46,125,50,0.3);
        }
        
        .btn-checkout-premium:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(46,125,50,0.4);
            background: linear-gradient(135deg, #1b5e20, #2e7d32);
        }
        
        /* Empty State Premium */
        .empty-state-premium {
            text-align: center;
            padding: 80px 30px;
            background: white;
            border-radius: 32px;
            margin: 20px;
            border: 1px solid rgba(46,125,50,0.1);
        }
        
        .empty-icon {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
        }
        
        .empty-icon i {
            font-size: 3.5rem;
            color: #4caf50;
        }
        
        .empty-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #1a2e1a;
            margin-bottom: 8px;
        }
        
        .btn-shop-premium {
            background: linear-gradient(135deg, #2e7d32, #4caf50);
            border-radius: 50px;
            padding: 12px 32px;
            color: white;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            margin-top: 20px;
        }
        
        .btn-shop-premium:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(46,125,50,0.3);
            color: white;
        }
        
        /* Container */
        .cart-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
            padding-bottom: 120px;
        }
        
        /* Floating Summary Desktop */
        @media (min-width: 768px) {
            .summary-premium {
                position: fixed;
                bottom: 20px;
                left: 50%;
                transform: translateX(-50%);
                width: 90%;
                max-width: 860px;
                margin: 0;
                animation: slideUp 0.4s ease;
            }
            
            .cart-container {
                padding-bottom: 100px;
            }
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateX(-50%) translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }
        }
        
        /* Animasi fade in */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .cart-item {
            animation: fadeIn 0.4s ease forwards;
        }
        
        .cart-item:nth-child(1) { animation-delay: 0.05s; }
        .cart-item:nth-child(2) { animation-delay: 0.1s; }
        .cart-item:nth-child(3) { animation-delay: 0.15s; }
        .cart-item:nth-child(4) { animation-delay: 0.2s; }
    </style>
</head>
<body>

<!-- HEADER PREMIUM -->
<div class="header-premium">
    <div class="d-flex justify-content-between align-items-center">
        <a href="index.php" class="back-btn">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div class="d-flex align-items-center">
            <i class="fas fa-shopping-bag" style="color: #2e7d32; font-size: 1.3rem;"></i>
            <span class="cart-badge"><?= $item_count; ?> Item</span>
        </div>
    </div>
</div>

<div class="cart-container">
    
    <?php if($item_count > 0){ ?>
        
        <!-- DAFTAR ITEM KERANJANG -->
        <?php while($d = mysqli_fetch_assoc($data)){ 
            $subtotal = $d['harga'] * $d['qty'];
            $total += $subtotal;
        ?>
        <div class="cart-item">
            <div class="row align-items-center g-3">
                <!-- Gambar -->
                <div class="col-3 col-md-2">
                    <div class="product-img-wrapper">
                        <?php if(!empty($d['gambar'])){ ?>
                            <img src="../upload/<?= $d['gambar']; ?>" class="product-img" alt="<?= $d['judul']; ?>">
                        <?php } else { ?>
                            <div class="product-img d-flex align-items-center justify-content-center">
                                <i class="fas fa-book" style="font-size: 2rem; color: #c8e6c9;"></i>
                            </div>
                        <?php } ?>
                    </div>
                </div>
                
                <!-- Info Produk -->
                <div class="col-5 col-md-6">
                    <div class="product-title"><?= htmlspecialchars($d['judul']); ?></div>
                    <div>
                        <span class="product-price">Rp <?= number_format($d['harga'],0,',','.'); ?></span>
                        <span class="product-price-final">Rp <?= number_format($d['harga'],0,',','.'); ?></span>
                    </div>
                </div>
                
                <!-- Qty & Hapus -->
                <div class="col-4 col-md-4">
                    <div class="d-flex justify-content-end align-items-center gap-2 gap-md-3">
                        <div class="qty-control-premium">
                            <a href="?minus=<?= $d['id']; ?>" class="qty-btn-premium minus">
                                <i class="fas fa-minus" style="font-size: 0.7rem;"></i>
                            </a>
                            <span class="qty-number-premium"><?= $d['qty']; ?></span>
                            <a href="?plus=<?= $d['id']; ?>" class="qty-btn-premium plus">
                                <i class="fas fa-plus" style="font-size: 0.7rem;"></i>
                            </a>
                        </div>
                        <a href="?hapus=<?= $d['id']; ?>" class="delete-btn-premium" onclick="return confirm('Hapus item ini?')">
                            <i class="far fa-trash-alt"></i>
                        </a>
                    </div>
                    <div class="text-end mt-2">
                        <span class="subtotal-premium">Rp <?= number_format($subtotal,0,',','.'); ?></span>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
        
    <?php } else { ?>
        
        <!-- EMPTY STATE PREMIUM -->
        <div class="empty-state-premium">
            <div class="empty-icon">
                <i class="fas fa-shopping-bag"></i>
            </div>
            <div class="empty-title">Keranjang Masih Kosong</div>
            <p class="text-muted" style="font-size: 0.9rem;">Yuk, mulai belanja buku favoritmu sekarang!</p>
            <a href="index.php" class="btn-shop-premium">
                <i class="fas fa-book-open"></i> Mulai Belanja
            </a>
        </div>
        
    <?php } ?>
    
</div>

<!-- SUMMARY PREMIUM (hanya tampil jika ada item) -->
<?php if($item_count > 0){ ?>
<div class="summary-premium">
    <div class="row align-items-center">
        <div class="col-6">
            <div class="summary-title">Total Belanja</div>
            <div class="summary-value">Rp <?= number_format($total,0,',','.'); ?></div>
        </div>
        <div class="col-6 text-end">
            <a href="checkout.php" class="btn-checkout-premium text-decoration-none">
                <i class="fas fa-credit-card me-2"></i> Checkout Sekarang
            </a>
        </div>
    </div>
</div>
<?php } ?>

</body>
</html>