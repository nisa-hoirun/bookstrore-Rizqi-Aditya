<?php 
include "../config/koneksi.php";
include "header.php";
include "sidebar.php";

// ================= HAPUS =================
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM users WHERE id='$id'");
    header("Location: user.php");
}

// ================= AMBIL DATA EDIT =================
$edit = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $edit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$id'"));
}

// ================= UPDATE =================
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];

    if(!empty($_POST['password'])){
        $password = md5($_POST['password']);
        mysqli_query($conn, "UPDATE users SET 
            nama='$nama',
            email='$email',
            password='$password'
            WHERE id='$id'
        ");
    } else {
        mysqli_query($conn, "UPDATE users SET 
            nama='$nama',
            email='$email'
            WHERE id='$id'
        ");
    }

    header("Location: user.php");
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
    
    .btn-gradient-warning {
        background: linear-gradient(135deg, #ff9800, #f57c00);
        border: none;
        transition: all 0.3s ease;
    }
    
    .btn-gradient-warning:hover {
        background: linear-gradient(135deg, #f57c00, #ff9800);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255,152,0,0.3);
    }
    
    .btn-gradient-danger {
        background: linear-gradient(135deg, #f44336, #d32f2f);
        border: none;
        transition: all 0.3s ease;
    }
    
    .btn-gradient-danger:hover {
        background: linear-gradient(135deg, #d32f2f, #f44336);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(244,67,54,0.3);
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
    
    /* User badge */
    .user-badge {
        background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
        color: #1b5e20;
        padding: 8px 15px;
        border-radius: 20px;
        font-weight: 500;
        font-size: 0.85rem;
        display: inline-block;
    }
    
    /* Avatar styling */
    .user-avatar {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #43a047, #1b5e20);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 1.2rem;
    }
    
    /* Email badge */
    .email-badge {
        background: #f5f5f5;
        color: #666;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        gap: 5px;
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
    
    /* Alert styling */
    .alert-gradient {
        background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
        border: none;
        color: #1b5e20;
        border-radius: 15px;
    }
</style>

<div class="content p-4" style="background: linear-gradient(135deg, #e8f5e9 0%, #ffffff 100%); min-height: 100vh;">

    <!-- Header -->
    <div class="fade-up mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h3 style="color: #1b5e20; font-weight: 700;">
                    <i class="fas fa-users me-2"></i>Data User
                </h3>
                <p class="mt-2" style="color: #2e7d32;">
                    <i class="fas fa-user-friends me-2"></i>Kelola data pengguna / pelanggan toko
                </p>
            </div>
            <div class="mt-3 mt-md-0">
                <div class="bg-white rounded-pill px-4 py-2 shadow-sm" style="border: 1px solid #c8e6c9;">
                    <i class="fas fa-chart-line text-success me-2"></i>
                    <span class="fw-bold" style="color: #2e7d32;">Total: <?= mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE role='user'")); ?> User</span>
                </div>
            </div>
        </div>
    </div>

    <!-- FORM EDIT USER (hanya muncul saat edit) -->
    <?php if($edit){ ?>
    <div class="card border-0 shadow fade-up" style="animation-delay: 0.1s; border-radius: 20px; overflow: hidden;">
        <div class="card-header border-0 py-3 px-4" style="background: linear-gradient(135deg, #ff9800, #f57c00);">
            <h5 class="mb-0 text-white">
                <i class="fas fa-user-edit me-2"></i>
                Edit User
            </h5>
        </div>
        <div class="card-body p-4" style="background: white;">
            <form method="POST">
                <input type="hidden" name="id" value="<?= $edit['id']; ?>">

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold" style="color: #2e7d32;">
                                <i class="fas fa-user me-1"></i>Nama Lengkap
                            </label>
                            <input type="text" name="nama" class="form-control form-gradient"
                                value="<?= $edit['nama']; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold" style="color: #2e7d32;">
                                <i class="fas fa-envelope me-1"></i>Email
                            </label>
                            <input type="email" name="email" class="form-control form-gradient"
                                value="<?= $edit['email']; ?>" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label fw-bold" style="color: #2e7d32;">
                                <i class="fas fa-lock me-1"></i>Password Baru
                            </label>
                            <input type="password" name="password" class="form-control form-gradient"
                                placeholder="Kosongkan jika tidak ingin mengubah password">
                            <small class="text-muted mt-1 d-block">
                                <i class="fas fa-info-circle me-1"></i>Isi password baru jika ingin mengganti
                            </small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <button name="update" class="btn btn-gradient-success px-4 me-2">
                            <i class="fas fa-save me-2"></i>Update User
                        </button>
                        <a href="user.php" class="btn btn-outline-gradient px-4">
                            <i class="fas fa-times me-2"></i>Batal
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <?php } ?>

    <!-- TABEL LIST USER -->
    <div class="card border-0 shadow fade-up mt-4" style="animation-delay: 0.2s; border-radius: 20px; overflow: hidden;">
        <div class="card-header border-0 py-3 px-4" style="background: linear-gradient(135deg, #388e3c, #4caf50);">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-white">
                    <i class="fas fa-list me-2"></i>Daftar User / Pelanggan
                </h5>
                <div>
                    <span class="badge bg-white text-success px-3 py-2 rounded-pill">
                        <i class="fas fa-database me-1"></i> 
                        <?= mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE role='user'")); ?> User
                    </span>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <?php
            $no = 1;
            $data = mysqli_query($conn, "SELECT * FROM users WHERE role='user' ORDER BY id DESC");
            
            if(mysqli_num_rows($data) > 0){
            ?>
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th style="width: 80px;">No</th>
                            <th>User</th>
                            <th>Informasi Kontak</th>
                            <th style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($u = mysqli_fetch_assoc($data)){ ?>
                        <tr>
                            <td>
                                <span class="user-badge">
                                    #<?= str_pad($no++, 2, '0', STR_PAD_LEFT); ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar me-3">
                                        <?= strtoupper(substr($u['nama'], 0, 1)); ?>
                                    </div>
                                    <div>
                                        <div class="fw-bold" style="color: #1b5e20;"><?= htmlspecialchars($u['nama']); ?></div>
                                        <small class="text-muted">
                                            <i class="fas fa-user-tag me-1"></i>Member
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="email-badge">
                                    <i class="fas fa-envelope me-1"></i>
                                    <?= htmlspecialchars($u['email']); ?>
                                </div>
                            </td>
                            <td>
                                <a href="?edit=<?= $u['id']; ?>" class="btn btn-gradient-warning btn-sm me-2" style="border-radius: 10px; padding: 6px 15px;">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </a>
                                <a href="?hapus=<?= $u['id']; ?>" class="btn btn-gradient-danger btn-sm" style="border-radius: 10px; padding: 6px 15px;"
                                   onclick="return confirm('Yakin ingin menghapus user <?= htmlspecialchars($u['nama']); ?>?')">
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
                <i class="fas fa-users-slash"></i>
                <h5 style="color: #2e7d32;">Belum Ada User</h5>
                <p class="text-muted">Belum ada pengguna yang mendaftar sebagai member</p>
            </div>
            <?php } ?>
        </div>
        <div class="card-footer bg-white border-0 py-3 px-4" style="border-top: 1px solid #e8f5e9;">
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    <i class="fas fa-info-circle me-1"></i> Hanya menampilkan user dengan role "user" (bukan admin)
                </small>
                <small class="text-success">
                    <i class="fas fa-check-circle me-1"></i> Terakhir diperbarui: <?= date('H:i:s'); ?>
                </small>
            </div>
        </div>
    </div>

</div>

<?php include "footer.php"; ?>