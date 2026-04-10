<?php include "header.php"; ?>
<?php include "sidebar.php"; ?>

<style>
    /* Animasi fade-in */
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
    
    /* Card hover effect */
    .stat-card {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .stat-card:hover {
        transform: translateY(-8px);
    }
    
    /* Table row hover */
    .table-hover tbody tr {
        transition: all 0.2s ease;
    }
    
    .table-hover tbody tr:hover {
        background: linear-gradient(90deg, #f1f8e9, #ffffff);
    }
    
    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }
    
    ::-webkit-scrollbar-track {
        background: #e8f5e9;
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb {
        background: #4caf50;
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: #2e7d32;
    }
    
    /* Pesan Card */
    .message-card {
        transition: all 0.3s ease;
        cursor: pointer;
        border-left: 4px solid transparent;
    }
    
    .message-card:hover {
        transform: translateX(5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .message-card.unread {
        background: linear-gradient(135deg, #fff3e0, #ffe0b2);
        border-left-color: #ff9800;
    }
    
    .message-card.replied {
        border-left-color: #4caf50;
    }
    
    .modal-body {
        max-height: 500px;
        overflow-y: auto;
    }
</style>

<div class="content p-4" style="background: linear-gradient(135deg, #e8f5e9 0%, #ffffff 100%); min-height: 100vh;">

    <!-- Header Welcome -->
    <div class="fade-up mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h3 style="color: #1b5e20; font-weight: 700;">
                    🌿 Selamat Datang, Admin!
                </h3>
                <p class="mt-2" style="color: #2e7d32;">
                    <i class="fas fa-calendar-alt me-2"></i>
                    <?= date('l, d F Y'); ?> | 
                    <i class="fas fa-chart-line ms-2 me-1"></i>
                    Update terakhir hari ini
                </p>
            </div>
            <div class="mt-3 mt-md-0">
                <div class="bg-white rounded-pill px-4 py-2 shadow-sm" style="border: 1px solid #c8e6c9;">
                    <i class="fas fa-store text-success me-2"></i>
                    <span class="fw-bold" style="color: #2e7d32;">Toko Buku Online</span>
                </div>
            </div>
        </div>
    </div>

    <?php
    include "../config/koneksi.php";

    // Statistik
    $buku = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM buku"));
    $kategori = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM kategori"));
    $user = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE role='user'"));
    $pesanan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pesanan"));
    
    // Statistik Pesan
    $total_pesan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pesan"));
    $pesan_belum_dibaca = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pesan WHERE status='belum_dibaca'"));
    $pesan_sudah_dibalas = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pesan WHERE status='dibalas'"));

    // Total pendapatan
    $result = mysqli_query($conn, "SELECT SUM(total) as total_uang FROM pesanan");
    $row = mysqli_fetch_assoc($result);
    $pendapatan = $row['total_uang'] ?? 0;
    ?>

    <!-- CARD STATISTIK dengan warna hijau gradasi -->
    <div class="row g-4">
        <div class="col-md-3 fade-up" style="animation-delay: 0.1s;">
            <div class="stat-card card border-0 shadow" style="background: linear-gradient(135deg, #43a047, #1b5e20); border-radius: 20px;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-2 text-white opacity-75">
                                <i class="fas fa-book-open me-1"></i> Total Buku
                            </h6>
                            <h2 class="mb-0 fw-bold text-white"><?= $buku; ?></h2>
                        </div>
                        <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                            <i class="fas fa-book" style="font-size: 1.8rem; color: white;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 fade-up" style="animation-delay: 0.2s;">
            <div class="stat-card card border-0 shadow" style="background: linear-gradient(135deg, #66bb6a, #2e7d32); border-radius: 20px;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-2 text-white opacity-75">
                                <i class="fas fa-tag me-1"></i> Kategori
                            </h6>
                            <h2 class="mb-0 fw-bold text-white"><?= $kategori; ?></h2>
                        </div>
                        <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                            <i class="fas fa-folder-open" style="font-size: 1.8rem; color: white;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 fade-up" style="animation-delay: 0.3s;">
            <div class="stat-card card border-0 shadow" style="background: linear-gradient(135deg, #81c784, #388e3c); border-radius: 20px;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-2 text-white opacity-75">
                                <i class="fas fa-user-friends me-1"></i> User
                            </h6>
                            <h2 class="mb-0 fw-bold text-white"><?= $user; ?></h2>
                        </div>
                        <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                            <i class="fas fa-users" style="font-size: 1.8rem; color: white;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 fade-up" style="animation-delay: 0.4s;">
            <div class="stat-card card border-0 shadow" style="background: linear-gradient(135deg, #a5d6a7, #4caf50); border-radius: 20px;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-2 text-white opacity-75">
                                <i class="fas fa-shopping-cart me-1"></i> Pesanan
                            </h6>
                            <h2 class="mb-0 fw-bold text-white"><?= $pesanan; ?></h2>
                        </div>
                        <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                            <i class="fas fa-truck" style="font-size: 1.8rem; color: white;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CARD PENDAPATAN & PESAN -->
    <div class="row g-4 mt-2">
        <div class="col-md-6 fade-up" style="animation-delay: 0.5s;">
            <div class="card border-0 shadow" style="border-radius: 20px; background: linear-gradient(135deg, #ffffff, #f1f8e9);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 style="color: #2e7d32; font-weight: 600;">
                                <i class="fas fa-money-bill-wave me-2"></i>Total Pendapatan
                            </h5>
                            <h3 class="fw-bold mb-0" style="color: #1b5e20;">Rp <?= number_format($pendapatan,0,',','.'); ?></h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-chart-line" style="font-size: 2rem; color: #2e7d32;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 fade-up" style="animation-delay: 0.55s;">
            <div class="card border-0 shadow" style="border-radius: 20px; background: linear-gradient(135deg, #ffffff, #fff3e0); cursor: pointer;" onclick="window.location.href='pesan.php'">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 style="color: #e65100; font-weight: 600;">
                                <i class="fas fa-envelope me-2"></i>Pesan Masuk
                            </h5>
                            <div class="d-flex gap-4 mt-2">
                                <div>
                                    <span class="fw-bold" style="font-size: 1.5rem; color: #2e7d32;"><?= $total_pesan; ?></span>
                                    <small class="text-muted">Total</small>
                                </div>
                                <div>
                                    <span class="fw-bold" style="font-size: 1.5rem; color: #ff9800;"><?= $pesan_belum_dibaca; ?></span>
                                    <small class="text-muted">Belum Dibaca</small>
                                </div>
                                <div>
                                    <span class="fw-bold" style="font-size: 1.5rem; color: #4caf50;"><?= $pesan_sudah_dibalas; ?></span>
                                    <small class="text-muted">Sudah Dibalas</small>
                                </div>
                            </div>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-envelope" style="font-size: 2rem; color: #ff9800;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TOMBOL EXPORT (HANYA EXPORT, TANPA KELOLA PESAN) -->
    <div class="mt-4 fade-up" style="animation-delay: 0.6s;">
        <a href="export_excel.php" class="btn btn-success shadow" style="background: linear-gradient(135deg, #43a047, #1b5e20); border: none; padding: 12px 30px; border-radius: 12px; font-weight: 500; transition: all 0.3s ease;">
            <i class="fas fa-file-excel me-2"></i> 📥 Export Data Pembelian (Excel)
        </a>
    </div>

    <!-- PESAN TERBARU -->
    <div class="card mt-4 border-0 shadow fade-up" style="animation-delay: 0.65s; border-radius: 20px; overflow: hidden;">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0" style="color: #2e7d32; font-weight: 600;">
                    <i class="fas fa-envelope me-2"></i>Pesan Terbaru dari Pelanggan
                </h5>
                <a href="pesan.php" class="btn btn-sm btn-outline-success rounded-pill">Lihat Semua →</a>
            </div>
        </div>
        <div class="card-body p-4">
            <?php
            // Ambil 5 pesan terbaru
            $query_pesan = mysqli_query($conn, "SELECT * FROM pesan ORDER BY tanggal_kirim DESC LIMIT 5");
            
            if(mysqli_num_rows($query_pesan) > 0){
                while($pesan = mysqli_fetch_assoc($query_pesan)){
                    $status_class = $pesan['status'] == 'belum_dibaca' ? 'unread' : ($pesan['status'] == 'dibalas' ? 'replied' : '');
                    $status_icon = $pesan['status'] == 'belum_dibaca' ? '🆕' : ($pesan['status'] == 'dibalas' ? '✅' : '📖');
            ?>
                <div class="message-card <?= $status_class; ?> card mb-3 border-0 shadow-sm" style="border-radius: 16px; cursor: pointer;" onclick="showMessageDetail(<?= $pesan['id']; ?>, '<?= addslashes($pesan['nama']); ?>', '<?= addslashes($pesan['email']); ?>', '<?= addslashes($pesan['subjek']); ?>', `<?= addslashes($pesan['pesan']); ?>`, '<?= addslashes($pesan['balasan']); ?>', '<?= $pesan['status']; ?>')">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; background: linear-gradient(135deg, #e8f5e9, #c8e6c9);">
                                    <i class="fas fa-user text-success" style="font-size: 1.2rem;"></i>
                                </div>
                                <div>
                                    <div class="fw-bold" style="color: #1b5e20;"><?= htmlspecialchars($pesan['nama']); ?></div>
                                    <div class="small text-muted"><?= htmlspecialchars($pesan['subjek']); ?></div>
                                    <div class="small text-muted">
                                        <i class="fas fa-calendar-alt me-1"></i>
                                        <?= date('d/m/Y H:i', strtotime($pesan['tanggal_kirim'])); ?>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <span class="badge rounded-pill px-3 py-2" style="background: <?= $pesan['status'] == 'belum_dibaca' ? '#ff9800' : ($pesan['status'] == 'dibalas' ? '#4caf50' : '#9e9e9e'); ?>; color: white;">
                                    <?= $status_icon; ?> <?= $pesan['status'] == 'belum_dibaca' ? 'Belum Dibaca' : ($pesan['status'] == 'dibalas' ? 'Sudah Dibalas' : 'Sudah Dibaca'); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php 
                }
            } else { 
            ?>
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-0">Belum ada pesan dari pelanggan</p>
                </div>
            <?php } ?>
        </div>
    </div>

    <!-- TABEL PESANAN TERBARU -->
    <div class="card mt-4 border-0 shadow fade-up" style="animation-delay: 0.7s; border-radius: 20px; overflow: hidden;">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="mb-0" style="color: #2e7d32; font-weight: 600;">
                <i class="fas fa-clock me-2"></i>Pesanan Terbaru
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead style="background: linear-gradient(135deg, #e8f5e9, #c8e6c9);">
                        <tr style="color: #1b5e20;">
                            <th class="ps-4">ID</th>
                            <th>User</th>
                            <th>Total</th>
                            <th>Metode</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $data = mysqli_query($conn, "
                        SELECT pesanan.*, users.nama 
                        FROM pesanan 
                        JOIN users ON pesanan.user_id = users.id
                        ORDER BY pesanan.id DESC 
                        LIMIT 5
                    ");

                    if($data && mysqli_num_rows($data) > 0) {
                        while($d = mysqli_fetch_assoc($data)){
                    ?>
                        <tr>
                            <td class="ps-4 fw-bold" style="color: #1b5e20;">#<?= $d['id']; ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background: #e8f5e9;">
                                        <i class="fas fa-user text-success" style="font-size: 14px;"></i>
                                    </div>
                                    <?= $d['nama']; ?>
                                </div>
                             </td>
                            <td class="fw-bold text-success">Rp <?= number_format($d['total'],0,',','.'); ?></td>
                            <td>
                                <?php if($d['metode'] == 'COD'){ ?>
                                    <span class="badge px-3 py-2 rounded-pill" style="background: linear-gradient(135deg, #ff9800, #f57c00);">
                                        🚚 COD
                                    </span>
                                <?php } else { ?>
                                    <span class="badge px-3 py-2 rounded-pill" style="background: linear-gradient(135deg, #2196f3, #1976d2);">
                                        💳 Transfer
                                    </span>
                                <?php } ?>
                             </td>
                            <td>
                                <?php if($d['status'] == 'Sudah Dibayar'){ ?>
                                    <span class="badge px-3 py-2 rounded-pill" style="background: linear-gradient(135deg, #4caf50, #2e7d32);">
                                        ✅ Sudah Dibayar
                                    </span>
                                <?php } elseif($d['status'] == 'Ditolak'){ ?>
                                    <span class="badge px-3 py-2 rounded-pill" style="background: linear-gradient(135deg, #f44336, #d32f2f);">
                                        ❌ Ditolak
                                    </span>
                                <?php } else { ?>
                                    <span class="badge px-3 py-2 rounded-pill" style="background: linear-gradient(135deg, #9e9e9e, #757575);">
                                        ⏳ <?= $d['status']; ?>
                                    </span>
                                <?php } ?>
                             </td>
                        </tr>
                    <?php 
                        }
                    } else { 
                    ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                <p class="text-muted mb-0">Belum ada pesanan</p>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- MODAL DETAIL PESAN -->
<div class="modal fade" id="messageModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-header" style="background: linear-gradient(135deg, #2e7d32, #4caf50); color: white; border-radius: 20px 20px 0 0;">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-envelope me-2"></i>Detail Pesan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="messageDetail"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-success" id="replyBtn" onclick="openReplyForm()">
                    <i class="fas fa-reply me-2"></i>Balas Pesan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL BALAS PESAN -->
<div class="modal fade" id="replyModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px;">
            <form method="POST" action="proses_balas_pesan.php">
                <div class="modal-header" style="background: linear-gradient(135deg, #ff9800, #f57c00); color: white; border-radius: 20px 20px 0 0;">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-reply me-2"></i>Balas Pesan
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="pesan_id" id="reply_pesan_id">
                    <input type="hidden" name="email_penerima" id="reply_email">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kepada</label>
                        <input type="text" class="form-control" id="reply_nama" readonly style="background: #f5f5f5;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Subjek</label>
                        <input type="text" class="form-control" id="reply_subjek" readonly style="background: #f5f5f5;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Balasan</label>
                        <textarea name="balasan" class="form-control" rows="5" required placeholder="Tulis balasan Anda di sini..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning text-white">
                        <i class="fas fa-paper-plane me-2"></i>Kirim Balasan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let currentMessage = null;

function showMessageDetail(id, nama, email, subjek, pesan, balasan, status) {
    currentMessage = { id, nama, email, subjek, pesan, balasan, status };
    
    let balasanHtml = '';
    if (balasan && balasan !== '') {
        balasanHtml = `
            <div class="mt-4 p-3" style="background: #e8f5e9; border-radius: 12px; border-left: 4px solid #4caf50;">
                <div class="fw-bold text-success mb-2">
                    <i class="fas fa-reply me-2"></i>Balasan Admin:
                </div>
                <p class="mb-0">${balasan.replace(/\n/g, '<br>')}</p>
            </div>
        `;
    }
    
    document.getElementById('messageDetail').innerHTML = `
        <div class="mb-3">
            <label class="text-muted small">Dari</label>
            <div class="fw-bold">${nama}</div>
            <div class="small text-muted">${email}</div>
        </div>
        <div class="mb-3">
            <label class="text-muted small">Subjek</label>
            <div class="fw-bold">${subjek}</div>
        </div>
        <div class="mb-3">
            <label class="text-muted small">Pesan</label>
            <div class="p-3 bg-light rounded-3" style="white-space: pre-line;">${pesan.replace(/\n/g, '<br>')}</div>
        </div>
        <div class="mb-3">
            <label class="text-muted small">
                <i class="fas fa-calendar-alt me-1"></i> Dikirim: ${new Date().toLocaleString()}
            </label>
        </div>
        ${balasanHtml}
    `;
    
    // Update status jadi sudah dibaca via AJAX
    fetch('update_baca_pesan.php?id=' + id);
    
    new bootstrap.Modal(document.getElementById('messageModal')).show();
}

function openReplyForm() {
    if (currentMessage) {
        document.getElementById('reply_pesan_id').value = currentMessage.id;
        document.getElementById('reply_email').value = currentMessage.email;
        document.getElementById('reply_nama').value = currentMessage.nama;
        document.getElementById('reply_subjek').value = 'Re: ' + currentMessage.subjek;
        
        bootstrap.Modal.getInstance(document.getElementById('messageModal')).hide();
        new bootstrap.Modal(document.getElementById('replyModal')).show();
    }
}
</script>

<?php include "footer.php"; ?>