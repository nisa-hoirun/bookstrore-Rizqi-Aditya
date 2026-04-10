<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

// Ambil cart
$data = mysqli_query($conn, "
    SELECT cart.*, buku.harga, buku.judul, buku.gambar 
    FROM cart 
    JOIN buku ON cart.buku_id = buku.id
    WHERE cart.user_id='$user_id'
");

$total = 0;
$items = [];
while($d = mysqli_fetch_assoc($data)){
    $subtotal = $d['harga'] * $d['qty'];
    $total += $subtotal;
    $items[] = $d;
}

// Jika kosong
if($total == 0){
?>
<!DOCTYPE html>
<html>
<head>
    <title>Checkout - BookStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #e8f5e9, #ffffff);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
        }
        .empty-card {
            background: white;
            border-radius: 28px;
            padding: 50px;
            text-align: center;
            max-width: 450px;
            margin: 100px auto;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
        }
        .empty-icon {
            width: 100px;
            height: 100px;
            background: #e8f5e9;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        .empty-icon i { font-size: 3rem; color: #2e7d32; }
    </style>
</head>
<body>
<div class="empty-card">
    <div class="empty-icon">
        <i class="fas fa-shopping-cart"></i>
    </div>
    <h4 style="color: #1a2e1a;">Keranjang Kosong</h4>
    <p class="text-muted">Belum ada item untuk di-checkout</p>
    <a href="index.php" class="btn" style="background: #2e7d32; color: white; border-radius: 40px; padding: 10px 30px; margin-top: 15px;">
        <i class="fas fa-arrow-left me-2"></i>Kembali Belanja
    </a>
</div>
</body>
</html>
<?php
exit;
}

// ================= PROSES CHECKOUT =================
if(isset($_POST['checkout'])){
    $metode = $_POST['metode'];
    
    mysqli_query($conn, "INSERT INTO pesanan (user_id, total, status, metode) 
    VALUES ('$user_id','$total','Menunggu Konfirmasi','$metode')");
    
    $id_pesanan = mysqli_insert_id($conn);
    
    mysqli_query($conn, "DELETE FROM cart WHERE user_id='$user_id'");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - BookStore</title>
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
            padding: 20px;
        }
        
        /* Container */
        .checkout-container {
            max-width: 550px;
            margin: 0 auto;
        }
        
        /* Header */
        .checkout-header {
            text-align: center;
            margin-bottom: 30px;
            padding-top: 10px;
        }
        
        .checkout-header .step {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #2e7d32, #4caf50);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            box-shadow: 0 8px 20px rgba(46,125,50,0.3);
        }
        
        .checkout-header .step i {
            font-size: 1.5rem;
            color: white;
        }
        
        .checkout-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1a2e1a;
            margin-bottom: 5px;
        }
        
        .checkout-header p {
            font-size: 0.85rem;
            color: #7a8a7a;
        }
        
        /* Main Card */
        .checkout-card {
            background: white;
            border-radius: 28px;
            padding: 28px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.06);
            border: 1px solid rgba(46,125,50,0.08);
            animation: fadeIn 0.4s ease;
        }
        
        /* Order Summary */
        .order-summary {
            background: #f8faf8;
            border-radius: 20px;
            padding: 18px;
            margin-bottom: 25px;
        }
        
        .summary-title {
            font-size: 0.85rem;
            font-weight: 600;
            color: #2e7d32;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }
        
        .order-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 0.85rem;
        }
        
        .order-item-name {
            color: #555;
        }
        
        .order-item-price {
            font-weight: 600;
            color: #1a2e1a;
        }
        
        .divider {
            height: 1px;
            background: #e8ece8;
            margin: 15px 0;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
        }
        
        .total-label {
            font-weight: 700;
            color: #1a2e1a;
        }
        
        .total-value {
            font-size: 1.3rem;
            font-weight: 800;
            color: #2e7d32;
        }
        
        /* Radio Payment */
        .payment-methods {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .payment-option {
            flex: 1;
            cursor: pointer;
        }
        
        .payment-option input {
            display: none;
        }
        
        .payment-card {
            background: #f8faf8;
            border: 2px solid #e8ece8;
            border-radius: 20px;
            padding: 15px;
            text-align: center;
            transition: all 0.2s;
            cursor: pointer;
        }
        
        .payment-option input:checked + .payment-card {
            border-color: #2e7d32;
            background: linear-gradient(135deg, #f0faf0, #ffffff);
            box-shadow: 0 4px 12px rgba(46,125,50,0.15);
        }
        
        .payment-card i {
            font-size: 1.8rem;
            display: block;
            margin-bottom: 8px;
        }
        
        .payment-card .cod-icon { color: #ff9800; }
        .payment-card .transfer-icon { color: #2196f3; }
        
        .payment-card span {
            font-size: 0.8rem;
            font-weight: 600;
            color: #333;
        }
        
        /* Button */
        .btn-checkout {
            background: linear-gradient(135deg, #2e7d32, #4caf50);
            border: none;
            border-radius: 50px;
            padding: 14px 24px;
            font-weight: 700;
            font-size: 1rem;
            color: white;
            width: 100%;
            transition: all 0.3s;
            margin-top: 15px;
        }
        
        .btn-checkout:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(46,125,50,0.35);
        }
        
        /* Success Section */
        .success-icon {
            width: 80px;
            height: 80px;
            background: #e8f5e9;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        
        .success-icon i {
            font-size: 2.5rem;
            color: #4caf50;
        }
        
        .qr-code {
            background: white;
            padding: 15px;
            border-radius: 20px;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin: 15px 0;
        }
        
        .qr-code img {
            max-width: 200px;
            border-radius: 12px;
        }
        
        .btn-action {
            background: #2e7d32;
            border: none;
            border-radius: 50px;
            padding: 12px;
            font-weight: 600;
            width: 100%;
            margin-bottom: 10px;
        }
        
        .btn-outline-action {
            background: transparent;
            border: 2px solid #2e7d32;
            border-radius: 50px;
            padding: 12px;
            font-weight: 600;
            color: #2e7d32;
            width: 100%;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        
        .btn-outline-action:hover {
            background: #2e7d32;
            color: white;
        }
        
        /* Back Link */
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #7a8a7a;
            text-decoration: none;
            font-size: 0.85rem;
        }
        
        .back-link:hover {
            color: #2e7d32;
        }
        
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Note */
        .note-text {
            font-size: 0.7rem;
            color: #aaa;
            text-align: center;
            margin-top: 15px;
        }
    </style>
</head>
<body>

<div class="checkout-container">
    
    <!-- Header -->
    <div class="checkout-header">
        <div class="step">
            <i class="fas fa-credit-card"></i>
        </div>
        <h2>Checkout</h2>
        <p>Konfirmasi pesanan dan pilih metode pembayaran</p>
    </div>
    
    <div class="checkout-card">
        
        <?php if(!isset($_POST['checkout'])){ ?>
        
        <!-- Ringkasan Pesanan -->
        <div class="order-summary">
            <div class="summary-title">
                <i class="fas fa-receipt me-2"></i> Ringkasan Pesanan
            </div>
            <?php foreach($items as $item){ ?>
            <div class="order-item">
                <span class="order-item-name"><?= htmlspecialchars($item['judul']); ?> <span class="text-muted">x<?= $item['qty']; ?></span></span>
                <span class="order-item-price">Rp <?= number_format($item['harga'] * $item['qty'],0,',','.'); ?></span>
            </div>
            <?php } ?>
            <div class="divider"></div>
            <div class="total-row">
                <span class="total-label">Total Pembayaran</span>
                <span class="total-value">Rp <?= number_format($total,0,',','.'); ?></span>
            </div>
        </div>
        
        <!-- Form Checkout (tanpa alamat) -->
        <form method="POST">
            
            <!-- Metode Pembayaran -->
            <div class="form-group">
                <label class="form-label" style="font-size: 0.85rem; font-weight: 600; color: #333; margin-bottom: 8px; display: block;">
                    <i class="fas fa-wallet" style="color: #2e7d32;"></i> Metode Pembayaran
                </label>
                <div class="payment-methods">
                    <label class="payment-option">
                        <input type="radio" name="metode" value="COD" required>
                        <div class="payment-card">
                            <i class="fas fa-truck cod-icon"></i>
                            <span>COD</span>
                            <small class="d-block text-muted" style="font-size: 0.65rem;">Bayar di Tempat</small>
                        </div>
                    </label>
                    <label class="payment-option">
                        <input type="radio" name="metode" value="Transfer" required>
                        <div class="payment-card">
                            <i class="fas fa-qrcode transfer-icon"></i>
                            <span>QRIS</span>
                            <small class="d-block text-muted" style="font-size: 0.65rem;">Transfer Bank</small>
                        </div>
                    </label>
                </div>
            </div>
            
            <button type="submit" name="checkout" class="btn-checkout">
                <i class="fas fa-lock me-2"></i> Konfirmasi Pesanan
            </button>
        </form>
        
        <div class="note-text">
            <i class="fas fa-info-circle me-1"></i> Pastikan data pesanan sudah benar
        </div>
        
        <a href="cart.php" class="back-link">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Keranjang
        </a>
        
        <?php } else { ?>
        
        <!-- SUCCESS SECTION -->
        <div class="text-center">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h4 style="color: #1a2e1a; font-weight: 700;">Pesanan Berhasil!</h4>
            <p class="text-muted small">Pesanan #<?= str_pad($id_pesanan, 5, '0', STR_PAD_LEFT); ?> telah dibuat</p>
            
            <div class="order-summary text-start mt-3">
                <div class="summary-title">
                    <i class="fas fa-receipt me-2"></i> Detail Pesanan
                </div>
                <div class="total-row mb-2">
                    <span class="total-label">Total</span>
                    <span class="total-value">Rp <?= number_format($total,0,',','.'); ?></span>
                </div>
                <div class="total-row">
                    <span class="total-label">Metode</span>
                    <span class="text-muted">
                        <?= $_POST['metode'] == 'COD' ? '💵 COD (Bayar di Tempat)' : '📱 Transfer / QRIS'; ?>
                    </span>
                </div>
            </div>
            
            <?php if($_POST['metode'] == "Transfer"){ ?>
                <div class="qr-code">
                    <img src="../upload/qris.png" alt="QRIS Code">
                </div>
                <p class="small text-muted">Scan QRIS di atas untuk melakukan pembayaran</p>
                <a href="upload_bukti.php?id=<?= $id_pesanan; ?>" class="btn-action btn text-white text-decoration-none d-block">
                    <i class="fas fa-upload me-2"></i> Upload Bukti Pembayaran
                </a>
            <?php } else { ?>
                <div class="alert" style="background: #e8f5e9; border-radius: 16px; padding: 15px; margin: 15px 0;">
                    <i class="fas fa-truck me-2" style="color: #2e7d32;"></i>
                    <span style="color: #1a2e1a; font-size: 0.85rem;">Silakan bayar saat barang diterima</span>
                </div>
            <?php } ?>
            
            <a href="index.php" class="btn-outline-action mt-2">
                <i class="fas fa-home me-2"></i> Kembali ke Beranda
            </a>
        </div>
        
        <?php } ?>
        
    </div>
    
</div>

</body>
</html>