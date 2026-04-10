<?php
include "../config/koneksi.php";
include "header.php";
include "sidebar.php";

// CETAK STRUK
if(isset($_GET['cetak'])){
    $id = $_GET['cetak'];
    $order = mysqli_fetch_assoc(mysqli_query($conn, "SELECT pesanan.*, users.nama, users.email FROM pesanan JOIN users ON pesanan.user_id = users.id WHERE pesanan.id='$id'"));
    ?>
    <!DOCTYPE html><html><head><title>Struk #<?= $id; ?></title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"><style>@media print{.no-print{display:none;}}body{background:#f5f5f5;font-family:'Courier New',monospace;padding:20px;}.struk-card{max-width:400px;margin:0 auto;background:white;border-radius:16px;padding:25px;box-shadow:0 10px 30px rgba(0,0,0,0.1);}.struk-header{text-align:center;border-bottom:1px dashed #ddd;padding-bottom:15px;margin-bottom:15px;}.struk-header h3{color:#2e7d32;}.struk-info table{width:100%;font-size:12px;}.struk-info td{padding:4px 0;}.struk-info td:first-child{width:100px;color:#666;}.struk-total{text-align:right;margin-top:10px;font-weight:bold;font-size:16px;color:#2e7d32;}.struk-footer{text-align:center;border-top:1px dashed #ddd;padding-top:15px;margin-top:15px;font-size:11px;color:#666;}.btn-print{background:linear-gradient(135deg,#2e7d32,#4caf50);border:none;border-radius:30px;padding:10px;color:white;font-weight:600;width:100%;margin-top:15px;}</style></head><body>
    <div class="struk-card"><div class="struk-header"><h3><i class="fas fa-book-open"></i> BookStore</h3><p>Jl. Toko Buku No. 123, Jakarta<br>Telp: (021) 1234-5678</p></div>
    <div class="struk-info"><table><tr><td>No. Pesanan</td><td>: #<?= str_pad($order['id'],5,'0',STR_PAD_LEFT); ?></td></tr>
    <tr><td>Tanggal</td><td>: <?= date('d/m/Y H:i'); ?></td></tr><tr><td>Pelanggan</td><td>: <?= htmlspecialchars($order['nama']); ?></td></tr>
    <tr><td>Metode</td><td>: <?= $order['metode'] == 'COD' ? 'COD (Bayar di Tempat)' : 'Transfer Bank'; ?></td></tr>
    <tr><td>Status</td><td>: <?= $order['status']; ?></td></tr></table></div>
    <div style="border-top:1px dashed #ddd;border-bottom:1px dashed #ddd;padding:10px 0;margin:10px 0;"><div style="display:flex;justify-content:space-between;font-weight:bold;"><span>Total Pembayaran</span><span>Rp <?= number_format($order['total'],0,',','.'); ?></span></div></div>
    <div class="struk-total">TOTAL: Rp <?= number_format($order['total'],0,',','.'); ?></div>
    <div class="struk-footer"><p>Terima kasih telah berbelanja di BookStore</p><p>Simpan struk ini sebagai bukti pembayaran</p></div>
    <button class="btn-print no-print" onclick="window.print()"><i class="fas fa-print me-2"></i> Cetak Struk</button>
    <a href="pesanan.php" class="btn btn-outline-secondary no-print" style="display:block;text-align:center;margin-top:10px;border-radius:30px;">Kembali</a></div>
    <script>window.onload=function(){setTimeout(function(){window.print();},500);}</script></body></html>
    <?php exit;
}

// KONFIRMASI & TOLAK
if(isset($_GET['konfirmasi'])){ mysqli_query($conn, "UPDATE pesanan SET status='Sudah Dibayar' WHERE id='$_GET[konfirmasi]'"); header("Location: pesanan.php"); exit(); }
if(isset($_GET['tolak'])){ mysqli_query($conn, "UPDATE pesanan SET status='Ditolak' WHERE id='$_GET[tolak]'"); header("Location: pesanan.php"); exit(); }
?>

<style>
    @keyframes fadeInUp{from{opacity:0;transform:translateY(30px);}to{opacity:1;transform:translateY(0);}}
    .fade-up{animation:fadeInUp 0.5s ease-out forwards;}
    .table-custom{border-radius:15px;overflow:hidden;}
    .table-custom thead th{background:linear-gradient(135deg,#1b5e20,#2e7d32);color:white;font-weight:600;border:none;padding:15px;}
    .table-custom tbody tr:hover{background:linear-gradient(90deg,#f1f8e9,#ffffff);}
    .badge-cod{background:linear-gradient(135deg,#ff9800,#f57c00);padding:8px 15px;border-radius:20px;color:white;}
    .badge-transfer{background:linear-gradient(135deg,#2196f3,#1976d2);padding:8px 15px;border-radius:20px;color:white;}
    .badge-paid{background:linear-gradient(135deg,#4caf50,#2e7d32);padding:8px 15px;border-radius:20px;color:white;}
    .badge-rejected{background:linear-gradient(135deg,#f44336,#d32f2f);padding:8px 15px;border-radius:20px;color:white;}
    .badge-pending{background:linear-gradient(135deg,#9e9e9e,#757575);padding:8px 15px;border-radius:20px;color:white;}
    .btn-gradient-success{background:linear-gradient(135deg,#4caf50,#2e7d32);border:none;border-radius:10px;padding:8px 15px;color:white;}
    .btn-gradient-danger{background:linear-gradient(135deg,#f44336,#d32f2f);border:none;border-radius:10px;padding:8px 15px;color:white;}
    .btn-info-cetak{background:linear-gradient(135deg,#17a2b8,#138496);border:none;border-radius:10px;padding:8px 15px;color:white;}
    .price-badge{background:linear-gradient(135deg,#e8f5e9,#c8e6c9);color:#1b5e20;padding:6px 12px;border-radius:20px;font-weight:600;}
    .status-card{background:white;border-radius:15px;padding:20px;text-align:center;box-shadow:0 4px 15px rgba(0,0,0,0.05);}
</style>

<div class="content p-4" style="background:linear-gradient(135deg,#e8f5e9 0%,#ffffff 100%);min-height:100vh;">
    <div class="fade-up mb-4"><div class="d-flex justify-content-between align-items-center"><div><h3 style="color:#1b5e20;font-weight:700;"><i class="fas fa-shopping-cart me-2"></i>Data Pesanan</h3><p style="color:#2e7d32;"><i class="fas fa-truck me-2"></i>Kelola pesanan pelanggan</p></div>
    <div class="bg-white rounded-pill px-4 py-2 shadow-sm"><i class="fas fa-chart-line text-success me-2"></i><span class="fw-bold" style="color:#2e7d32;">Total: <?= mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pesanan")); ?> Pesanan</span></div></div></div>

    <?php $total=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pesanan")); $pending=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pesanan WHERE status='Menunggu Konfirmasi'")); $paid=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pesanan WHERE status='Sudah Dibayar'")); $rejected=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pesanan WHERE status='Ditolak'")); ?>
    <div class="row g-3 mb-4 fade-up">
        <div class="col-md-3"><div class="status-card"><div class="rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width:50px;height:50px;background:#e8f5e9;"><i class="fas fa-shopping-cart" style="color:#2e7d32;font-size:1.5rem;"></i></div><h4 class="mb-0" style="color:#1b5e20;"><?= $total; ?></h4><small>Total Pesanan</small></div></div>
        <div class="col-md-3"><div class="status-card"><div class="rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width:50px;height:50px;background:#fff3e0;"><i class="fas fa-clock" style="color:#ff9800;font-size:1.5rem;"></i></div><h4 class="mb-0" style="color:#e65100;"><?= $pending; ?></h4><small>Menunggu</small></div></div>
        <div class="col-md-3"><div class="status-card"><div class="rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width:50px;height:50px;background:#e8f5e9;"><i class="fas fa-check-circle" style="color:#4caf50;font-size:1.5rem;"></i></div><h4 class="mb-0" style="color:#2e7d32;"><?= $paid; ?></h4><small>Dibayar</small></div></div>
        <div class="col-md-3"><div class="status-card"><div class="rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width:50px;height:50px;background:#ffebee;"><i class="fas fa-times-circle" style="color:#f44336;font-size:1.5rem;"></i></div><h4 class="mb-0" style="color:#c62828;"><?= $rejected; ?></h4><small>Ditolak</small></div></div>
    </div>

    <div class="card border-0 shadow fade-up" style="border-radius:20px;overflow:hidden;">
        <div class="card-header border-0 py-3 px-4" style="background:linear-gradient(135deg,#388e3c,#4caf50);"><h5 class="mb-0 text-white"><i class="fas fa-list me-2"></i>Daftar Pesanan</h5></div>
        <div class="card-body p-0"><?php $data=mysqli_query($conn,"SELECT pesanan.*, users.nama FROM pesanan JOIN users ON pesanan.user_id = users.id ORDER BY pesanan.id DESC");
        if(mysqli_num_rows($data)>0){ ?><div class="table-responsive"><table class="table table-custom mb-0"><thead><tr><th>ID</th><th>Pelanggan</th><th>Total</th><th>Metode</th><th>Bukti</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody><?php while($d=mysqli_fetch_assoc($data)){ ?><tr><td class="fw-bold">#<?= str_pad($d['id'],5,'0',STR_PAD_LEFT); ?><br><small><?= date('d/m/Y H:i'); ?></small></td>
        <td><div class="d-flex align-items-center"><div class="rounded-circle me-2 d-flex align-items-center justify-content-center" style="width:35px;height:35px;background:#e8f5e9;"><i class="fas fa-user" style="color:#2e7d32;"></i></div><?= htmlspecialchars($d['nama']); ?></div></td>
        <td><span class="price-badge">Rp <?= number_format($d['total'],0,',','.'); ?></span></td>
        <td><?= $d['metode']=='COD'?'<span class="badge-cod"><i class="fas fa-truck me-1"></i> COD</span>':'<span class="badge-transfer"><i class="fas fa-university me-1"></i> Transfer</span>'; ?></td>
        <td class="text-center"><?php if($d['bukti']){ ?><a href="../upload/<?= $d['bukti']; ?>" target="_blank" class="btn btn-outline-success btn-sm">Lihat</a><?php }else{ ?>-<?php } ?></td>
        <td><?php if($d['status']=='Sudah Dibayar'){ ?><span class="badge-paid"><i class="fas fa-check-circle me-1"></i> Sudah Dibayar</span><?php }elseif($d['status']=='Ditolak'){ ?><span class="badge-rejected"><i class="fas fa-times-circle me-1"></i> Ditolak</span><?php }else{ ?><span class="badge-pending"><i class="fas fa-clock me-1"></i> <?= $d['status']; ?></span><?php } ?></td>
        <td><div class="d-flex flex-wrap gap-2"><?php if($d['status']=='Menunggu Konfirmasi'||$d['status']=='Menunggu Pembayaran'){ ?><a href="?konfirmasi=<?= $d['id']; ?>" class="btn-gradient-success btn-sm" onclick="return confirm('Konfirmasi pesanan?')"><i class="fas fa-check me-1"></i> Terima</a><a href="?tolak=<?= $d['id']; ?>" class="btn-gradient-danger btn-sm" onclick="return confirm('Tolak pesanan?')"><i class="fas fa-times me-1"></i> Tolak</a><?php } ?><a href="?cetak=<?= $d['id']; ?>" class="btn-info-cetak btn-sm" target="_blank"><i class="fas fa-print me-1"></i> Cetak</a></div></td></tr><?php } ?></tbody></table></div><?php }else{ ?><div class="empty-state text-center p-5"><i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i><h5>Belum Ada Pesanan</h5></div><?php } ?></div>
        <div class="card-footer bg-white border-0 py-3 px-4"><small><i class="fas fa-info-circle me-1"></i> Pesanan "Menunggu Konfirmasi" perlu segera diproses</small></div>
    </div>
</div>
<?php include "footer.php"; ?>