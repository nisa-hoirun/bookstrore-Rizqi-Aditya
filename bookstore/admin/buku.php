<?php 
include "../config/koneksi.php";
include "header.php";
include "sidebar.php";

// ================= TAMBAH =================
if(isset($_POST['tambah'])){
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    $nama_baru = '';

    if($gambar && $tmp){
        $ext = pathinfo($gambar, PATHINFO_EXTENSION);
        $nama_baru = time() . '_' . md5(uniqid()) . '.' . $ext;
        
        // Pastikan folder upload ada
        if(!is_dir("../upload")){
            mkdir("../upload", 0777, true);
        }
        
        move_uploaded_file($tmp, "../upload/" . $nama_baru);
    }

    mysqli_query($conn, "INSERT INTO buku 
        (judul, penulis, harga, kategori_id, gambar) 
        VALUES ('$judul','$penulis','$harga','$kategori','$nama_baru')");
    
    header("Location: buku.php");
    exit();
}

// ================= HAPUS =================
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];

    // hapus gambar juga
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM buku WHERE id='$id'"));
    if($data['gambar'] && file_exists("../upload/".$data['gambar'])){
        unlink("../upload/".$data['gambar']);
    }

    mysqli_query($conn, "DELETE FROM buku WHERE id='$id'");
    header("Location: buku.php");
    exit();
}

// ================= AMBIL DATA EDIT =================
$edit = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $edit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM buku WHERE id='$id'"));
}

// ================= UPDATE =================
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    if($gambar && $tmp){
        // Hapus gambar lama
        $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM buku WHERE id='$id'"));
        if($old['gambar'] && file_exists("../upload/".$old['gambar'])){
            unlink("../upload/".$old['gambar']);
        }
        
        // Upload gambar baru
        $ext = pathinfo($gambar, PATHINFO_EXTENSION);
        $nama_baru = time() . '_' . md5(uniqid()) . '.' . $ext;
        move_uploaded_file($tmp, "../upload/" . $nama_baru);
        
        mysqli_query($conn, "UPDATE buku SET 
            judul='$judul',
            penulis='$penulis',
            harga='$harga',
            kategori_id='$kategori',
            gambar='$nama_baru'
            WHERE id='$id'
        ");
    } else {
        mysqli_query($conn, "UPDATE buku SET 
            judul='$judul',
            penulis='$penulis',
            harga='$harga',
            kategori_id='$kategori'
            WHERE id='$id'
        ");
    }

    header("Location: buku.php");
    exit();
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
    
    /* Book card image preview */
    .book-preview {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    
    .book-preview-lg {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    
    .book-preview:hover, .book-preview-lg:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    }
    
    /* Price badge */
    .price-badge {
        background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
        color: #1b5e20;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.9rem;
        display: inline-block;
    }
    
    /* Category badge */
    .category-badge {
        background: linear-gradient(135deg, #e3f2fd, #bbdefb);
        color: #1565c0;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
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
                    <i class="fas fa-book me-2"></i>Data Buku
                </h3>
                <p class="mt-2" style="color: #2e7d32;">
                    <i class="fas fa-book-open me-2"></i>Kelola koleksi buku toko Anda
                </p>
            </div>
            <div class="mt-3 mt-md-0">
                <div class="bg-white rounded-pill px-4 py-2 shadow-sm" style="border: 1px solid #c8e6c9;">
                    <i class="fas fa-chart-line text-success me-2"></i>
                    <span class="fw-bold" style="color: #2e7d32;">Total: <?= mysqli_num_rows(mysqli_query($conn, "SELECT * FROM buku")); ?> Buku</span>
                </div>
            </div>
        </div>
    </div>

    <!-- FORM TAMBAH/EDIT BUKU -->
    <div class="card border-0 shadow fade-up" style="animation-delay: 0.1s; border-radius: 20px; overflow: hidden;">
        <div class="card-header border-0 py-3 px-4" style="background: linear-gradient(135deg, #1b5e20, #2e7d32);">
            <h5 class="mb-0 text-white">
                <i class="fas <?= $edit ? 'fa-edit' : 'fa-plus-circle'; ?> me-2"></i>
                <?= $edit ? 'Edit Buku' : 'Tambah Buku Baru'; ?>
            </h5>
        </div>
        <div class="card-body p-4" style="background: white;">
            <form method="POST" enctype="multipart/form-data">
                <?php if($edit){ ?>
                    <input type="hidden" name="id" value="<?= $edit['id']; ?>">
                <?php } ?>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold" style="color: #2e7d32;">
                                <i class="fas fa-heading me-1"></i>Judul Buku
                            </label>
                            <input type="text" name="judul" class="form-control form-gradient"
                                value="<?= htmlspecialchars($edit['judul'] ?? ''); ?>" 
                                placeholder="Masukkan judul buku" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold" style="color: #2e7d32;">
                                <i class="fas fa-user-edit me-1"></i>Penulis
                            </label>
                            <input type="text" name="penulis" class="form-control form-gradient"
                                value="<?= htmlspecialchars($edit['penulis'] ?? ''); ?>" 
                                placeholder="Masukkan nama penulis" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold" style="color: #2e7d32;">
                                <i class="fas fa-money-bill-wave me-1"></i>Harga Buku
                            </label>
                            <input type="number" name="harga" class="form-control form-gradient"
                                value="<?= $edit['harga'] ?? ''; ?>" 
                                placeholder="Masukkan harga buku" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold" style="color: #2e7d32;">
                                <i class="fas fa-tag me-1"></i>Kategori
                            </label>
                            <select name="kategori" class="form-control form-gradient" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php
                                $kat = mysqli_query($conn, "SELECT * FROM kategori");
                                while($k = mysqli_fetch_assoc($kat)){
                                    $selected = ($edit && $edit['kategori_id'] == $k['id']) ? 'selected' : '';
                                    echo "<option value='".$k['id']."' $selected>".htmlspecialchars($k['nama_kategori'])."</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label fw-bold" style="color: #2e7d32;">
                                <i class="fas fa-image me-1"></i>Gambar Buku
                            </label>
                            <input type="file" name="gambar" class="form-control form-gradient" accept="image/*">
                            <small class="text-muted mt-1 d-block">
                                <i class="fas fa-info-circle me-1"></i>Format: JPG, PNG, JPEG. Kosongkan jika tidak ingin mengubah gambar.
                            </small>
                            <?php if($edit && !empty($edit['gambar']) && file_exists("../upload/".$edit['gambar'])){ ?>
                                <div class="mt-3">
                                    <label class="text-muted small">Preview Gambar Saat Ini:</label><br>
                                    <img src="../upload/<?= $edit['gambar']; ?>" class="book-preview-lg" style="width: 80px; height: 80px; object-fit: cover; border-radius: 12px;">
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <?php if($edit){ ?>
                            <button name="update" class="btn btn-gradient-success px-4 me-2">
                                <i class="fas fa-save me-2"></i>Update Buku
                            </button>
                            <a href="buku.php" class="btn btn-outline-gradient px-4">
                                <i class="fas fa-times me-2"></i>Batal
                            </a>
                        <?php } else { ?>
                            <button name="tambah" class="btn btn-gradient-primary px-4">
                                <i class="fas fa-plus-circle me-2"></i>Simpan Buku
                            </button>
                        <?php } ?>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- TABEL LIST BUKU -->
    <div class="card border-0 shadow fade-up mt-4" style="animation-delay: 0.2s; border-radius: 20px; overflow: hidden;">
        <div class="card-header border-0 py-3 px-4" style="background: linear-gradient(135deg, #388e3c, #4caf50);">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-white">
                    <i class="fas fa-list me-2"></i>Daftar Buku
                </h5>
                <div>
                    <span class="badge bg-white text-success px-3 py-2 rounded-pill">
                        <i class="fas fa-database me-1"></i> 
                        <?= mysqli_num_rows(mysqli_query($conn, "SELECT * FROM buku")); ?> Buku
                    </span>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <?php
            $no = 1;
            $data = mysqli_query($conn, "
                SELECT buku.*, kategori.nama_kategori 
                FROM buku 
                JOIN kategori ON buku.kategori_id = kategori.id
                ORDER BY buku.id DESC
            ");
            
            if(mysqli_num_rows($data) > 0){
            ?>
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th style="width: 100px;">Gambar</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Harga</th>
                            <th>Kategori</th>
                            <th style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($d = mysqli_fetch_assoc($data)){ ?>
                        <tr>
                            <td>
                                <span class="badge-category" style="background: linear-gradient(135deg, #e8f5e9, #c8e6c9); color: #1b5e20; padding: 6px 12px; border-radius: 20px;">
                                    <?= $no++; ?>
                                </span>
                            </td>
                            <td>
                                <?php if(!empty($d['gambar']) && file_exists("../upload/".$d['gambar'])){ ?>
                                    <img src="../upload/<?= $d['gambar']; ?>" class="book-preview" style="width: 60px; height: 60px; object-fit: cover; border-radius: 12px;">
                                <?php } else { ?>
                                    <div class="d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background: linear-gradient(135deg, #e8f5e9, #c8e6c9); border-radius: 12px;">
                                        <i class="fas fa-book" style="font-size: 24px; color: #4caf50;"></i>
                                    </div>
                                <?php } ?>
                            </td>
                            <td>
                                <div class="fw-bold" style="color: #1b5e20;"><?= htmlspecialchars($d['judul']); ?></div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-user text-muted me-2"></i>
                                    <?= htmlspecialchars($d['penulis']); ?>
                                </div>
                            </td>
                            <td>
                                <span class="price-badge">
                                    <i class="fas fa-tag me-1"></i>Rp <?= number_format($d['harga'],0,',','.'); ?>
                                </span>
                            </td>
                            <td>
                                <span class="category-badge">
                                    <i class="fas fa-folder me-1"></i><?= htmlspecialchars($d['nama_kategori']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="?edit=<?= $d['id']; ?>" class="btn btn-sm btn-warning me-2" style="border-radius: 10px;">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </a>
                                <a href="?hapus=<?= $d['id']; ?>" class="btn btn-sm btn-danger" style="border-radius: 10px;"
                                   onclick="return confirm('Yakin ingin menghapus buku <?= htmlspecialchars($d['judul']); ?>?')">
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
                <i class="fas fa-book-open"></i>
                <h5 style="color: #2e7d32;">Belum Ada Buku</h5>
                <p class="text-muted">Silakan tambah buku baru menggunakan form di atas</p>
                <button class="btn btn-gradient-primary mt-3" onclick="document.querySelector('input[name=judul]').focus()">
                    <i class="fas fa-plus-circle me-2"></i>Tambah Buku Sekarang
                </button>
            </div>
            <?php } ?>
        </div>
        <div class="card-footer bg-white border-0 py-3 px-4" style="border-top: 1px solid #e8f5e9;">
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    <i class="fas fa-info-circle me-1"></i> Data buku akan tampil di halaman utama toko
                </small>
                <small class="text-success">
                    <i class="fas fa-check-circle me-1"></i> Terakhir diperbarui: <?= date('H:i:s'); ?>
                </small>
            </div>
        </div>
    </div>

</div>

<?php include "footer.php"; ?>