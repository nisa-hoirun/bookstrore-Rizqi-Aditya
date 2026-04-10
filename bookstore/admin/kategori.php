<?php 
include "../config/koneksi.php";
include "header.php";
include "sidebar.php";

// ================= TAMBAH =================
if(isset($_POST['tambah'])){
    $nama = $_POST['nama'];
    mysqli_query($conn, "INSERT INTO kategori (nama_kategori) VALUES ('$nama')");
}

// ================= HAPUS =================
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM kategori WHERE id='$id'");
    header("Location: kategori.php");
}

// ================= AMBIL EDIT =================
$edit = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $edit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM kategori WHERE id='$id'"));
}

// ================= UPDATE =================
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $nama = $_POST['nama'];

    mysqli_query($conn, "UPDATE kategori SET nama_kategori='$nama' WHERE id='$id'");
    header("Location: kategori.php");
}
?>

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
    .card-hover {
        transition: all 0.3s ease;
    }
    
    .card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important;
    }
    
    /* Table styling */
    .table-custom {
        border-radius: 15px;
        overflow: hidden;
    }
    
    .table-custom thead th {
        background: linear-gradient(135deg, #1b5e20, #2e7d32);
        color: white;
        font-weight: 600;
        border: none;
        padding: 15px;
    }
    
    .table-custom tbody tr {
        transition: all 0.2s ease;
    }
    
    .table-custom tbody tr:hover {
        background: linear-gradient(90deg, #f1f8e9, #ffffff);
    }
    
    .table-custom tbody td {
        padding: 12px 15px;
        vertical-align: middle;
    }
    
    /* Button styling */
    .btn-gradient-success {
        background: linear-gradient(135deg, #43a047, #1b5e20);
        border: none;
        transition: all 0.3s ease;
    }
    
    .btn-gradient-success:hover {
        background: linear-gradient(135deg, #1b5e20, #43a047);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(67,160,71,0.3);
    }
    
    .btn-gradient-primary {
        background: linear-gradient(135deg, #2196f3, #1976d2);
        border: none;
        transition: all 0.3s ease;
    }
    
    .btn-gradient-primary:hover {
        background: linear-gradient(135deg, #1976d2, #2196f3);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(33,150,243,0.3);
    }
    
    .btn-outline-gradient {
        border: 2px solid #4caf50;
        background: transparent;
        color: #2e7d32;
        transition: all 0.3s ease;
    }
    
    .btn-outline-gradient:hover {
        background: linear-gradient(135deg, #4caf50, #2e7d32);
        color: white;
        transform: translateY(-2px);
    }
    
    /* Form input styling */
    .form-gradient {
        border: 2px solid #e8f5e9;
        border-radius: 12px;
        padding: 12px 15px;
        transition: all 0.3s ease;
    }
    
    .form-gradient:focus {
        border-color: #4caf50;
        box-shadow: 0 0 0 3px rgba(76,175,80,0.2);
        outline: none;
    }
    
    /* Badge styling */
    .badge-category {
        background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
        color: #1b5e20;
        padding: 8px 15px;
        border-radius: 20px;
        font-weight: 500;
        font-size: 0.85rem;
    }
    
    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }
    
    .empty-state i {
        font-size: 4rem;
        color: #c8e6c9;
        margin-bottom: 20px;
    }
</style>

<div class="content p-4" style="background: linear-gradient(135deg, #e8f5e9 0%, #ffffff 100%); min-height: 100vh;">

    <!-- Header -->
    <div class="fade-up mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h3 style="color: #1b5e20; font-weight: 700;">
                    <i class="fas fa-tags me-2"></i>Data Kategori
                </h3>
                <p class="mt-2" style="color: #2e7d32;">
                    <i class="fas fa-folder-open me-2"></i>Kelola kategori buku Anda di sini
                </p>
            </div>
            <div class="mt-3 mt-md-0">
                <div class="bg-white rounded-pill px-4 py-2 shadow-sm" style="border: 1px solid #c8e6c9;">
                    <i class="fas fa-chart-line text-success me-2"></i>
                    <span class="fw-bold" style="color: #2e7d32;">Total: <?= mysqli_num_rows(mysqli_query($conn, "SELECT * FROM kategori")); ?> Kategori</span>
                </div>
            </div>
        </div>
    </div>

    <!-- FORM TAMBAH/EDIT KATEGORI -->
    <div class="card border-0 shadow fade-up" style="animation-delay: 0.1s; border-radius: 20px; overflow: hidden;">
        <div class="card-header border-0 py-3 px-4" style="background: linear-gradient(135deg, #1b5e20, #2e7d32);">
            <h5 class="mb-0 text-white">
                <i class="fas <?= $edit ? 'fa-edit' : 'fa-plus-circle'; ?> me-2"></i>
                <?= $edit ? 'Edit Kategori' : 'Tambah Kategori Baru'; ?>
            </h5>
        </div>
        <div class="card-body p-4" style="background: white;">
            <form method="POST">
                <?php if($edit){ ?>
                    <input type="hidden" name="id" value="<?= $edit['id']; ?>">
                <?php } ?>

                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label class="form-label fw-bold" style="color: #2e7d32;">
                                <i class="fas fa-tag me-1"></i>Nama Kategori
                            </label>
                            <input type="text" name="nama" class="form-control form-gradient"
                                value="<?= $edit['nama_kategori'] ?? '' ?>" 
                                placeholder="Masukkan nama kategori (contoh: Novel, Komik, Pelajaran)"
                                required>
                            <small class="text-muted mt-1 d-block">
                                <i class="fas fa-info-circle me-1"></i>Nama kategori harus unik dan mudah diingat
                            </small>
                        </div>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <?php if($edit){ ?>
                            <button name="update" class="btn btn-gradient-success w-100 me-2">
                                <i class="fas fa-save me-2"></i>Update Kategori
                            </button>
                            <a href="kategori.php" class="btn btn-outline-gradient w-100">
                                <i class="fas fa-times me-2"></i>Batal
                            </a>
                        <?php } else { ?>
                            <button name="tambah" class="btn btn-gradient-primary w-100">
                                <i class="fas fa-plus-circle me-2"></i>Tambah Kategori
                            </button>
                        <?php } ?>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- TABEL LIST KATEGORI -->
    <div class="card border-0 shadow fade-up mt-4" style="animation-delay: 0.2s; border-radius: 20px; overflow: hidden;">
        <div class="card-header border-0 py-3 px-4" style="background: linear-gradient(135deg, #388e3c, #4caf50);">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-white">
                    <i class="fas fa-list me-2"></i>Daftar Kategori
                </h5>
                <div>
                    <span class="badge bg-white text-success px-3 py-2 rounded-pill">
                        <i class="fas fa-database me-1"></i> 
                        <?= mysqli_num_rows(mysqli_query($conn, "SELECT * FROM kategori")); ?> Data
                    </span>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <?php
            $no = 1;
            $data = mysqli_query($conn, "SELECT * FROM kategori ORDER BY id DESC");
            
            if(mysqli_num_rows($data) > 0){
            ?>
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th style="width: 80px;">No</th>
                            <th>Nama Kategori</th>
                            <th style="width: 180px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($k = mysqli_fetch_assoc($data)){ ?>
                        <tr>
                            <td>
                                <span class="badge-category">
                                    #<?= str_pad($no++, 2, '0', STR_PAD_LEFT); ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle me-3 d-flex align-items-center justify-content-center" 
                                         style="width: 40px; height: 40px; background: linear-gradient(135deg, #e8f5e9, #c8e6c9);">
                                        <i class="fas fa-tag" style="color: #2e7d32;"></i>
                                    </div>
                                    <span class="fw-bold" style="color: #1b5e20;"><?= htmlspecialchars($k['nama_kategori']); ?></span>
                                </div>
                            </td>
                            <td>
                                <a href="?edit=<?= $k['id']; ?>" class="btn btn-sm btn-warning me-2" style="border-radius: 10px;">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </a>
                                <a href="?hapus=<?= $k['id']; ?>" class="btn btn-sm btn-danger" style="border-radius: 10px;"
                                   onclick="return confirm('Yakin ingin menghapus kategori <?= htmlspecialchars($k['nama_kategori']); ?>?')">
                                    <i class="fas fa-trash me-1"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <?php } else { ?>
            <div class="empty-state">
                <i class="fas fa-folder-open"></i>
                <h5 style="color: #2e7d32;">Belum Ada Kategori</h5>
                <p class="text-muted">Silakan tambah kategori baru menggunakan form di atas</p>
                <button class="btn btn-gradient-primary mt-3" onclick="document.querySelector('input[name=nama]').focus()">
                    <i class="fas fa-plus-circle me-2"></i>Tambah Kategori Sekarang
                </button>
            </div>
            <?php } ?>
        </div>
        <div class="card-footer bg-white border-0 py-3 px-4" style="border-top: 1px solid #e8f5e9;">
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    <i class="fas fa-info-circle me-1"></i> Data kategori akan berpengaruh pada buku yang ditambahkan
                </small>
                <small class="text-success">
                    <i class="fas fa-check-circle me-1"></i> Terakhir diperbarui: <?= date('H:i:s'); ?>
                </small>
            </div>
        </div>
    </div>

</div>

<?php include "footer.php"; ?>