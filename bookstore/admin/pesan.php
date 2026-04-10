<?php
session_start();

// Debug session
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Cek login admin - PERHATIKAN INI
if(!isset($_SESSION['admin_id'])) {
    // Jika tidak ada session, cek apakah ada session lain
    if(!isset($_SESSION['admin_username'])) {
        header("Location: login.php");
        exit();
    }
}

include "../config/koneksi.php";

// Cek koneksi database
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Ambil semua pesan dari database
$query = mysqli_query($conn, "SELECT * FROM pesan ORDER BY id DESC");

// Cek apakah query berhasil
if(!$query) {
    die("Query error: " . mysqli_error($conn));
}

$total_pesan = mysqli_num_rows($query);
$belum_dibaca = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pesan WHERE status='belum_dibaca'"));

// Proses balas pesan
if(isset($_POST['balas_pesan'])) {
    $id = mysqli_real_escape_string($conn, $_POST['pesan_id']);
    $balasan = mysqli_real_escape_string($conn, $_POST['balasan']);
    
    $update = mysqli_query($conn, "UPDATE pesan SET balasan='$balasan', status='dibalas', tanggal_balas=NOW() WHERE id='$id'");
    
    if($update) {
        $success = "Balasan berhasil dikirim!";
        // Refresh halaman
        header("Location: pesan.php?detail=$id");
        exit();
    } else {
        $error = "Gagal mengirim balasan: " . mysqli_error($conn);
    }
}

// Hapus pesan
if(isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    mysqli_query($conn, "DELETE FROM pesan WHERE id='$id'");
    header("Location: pesan.php");
    exit();
}

// Ambil detail
$detail = null;
if(isset($_GET['detail'])) {
    $id = mysqli_real_escape_string($conn, $_GET['detail']);
    $detail_query = mysqli_query($conn, "SELECT * FROM pesan WHERE id='$id'");
    $detail = mysqli_fetch_assoc($detail_query);
    
    if($detail && $detail['status'] == 'belum_dibaca') {
        mysqli_query($conn, "UPDATE pesan SET status='sudah_dibaca', tanggal_baca=NOW() WHERE id='$id'");
        $detail['status'] = 'sudah_dibaca';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Masuk - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3">
            <?php include "sidebar.php"; ?>
        </div>
        <div class="col-md-9">
            <div class="p-4">
                <h2><i class="fas fa-envelope me-2 text-success"></i>Pesan Masuk</h2>
                <p>Total pesan: <strong><?= $total_pesan ?></strong> | Belum dibaca: <strong class="text-warning"><?= $belum_dibaca ?></strong></p>
                
                <?php if($total_pesan == 0): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Belum ada pesan. Coba kirim pesan dari <strong>user/kirim_pesan.php</strong>
                    </div>
                <?php else: ?>
                    <table class="table table-bordered">
                        <thead class="table-success">
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Subjek</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($query)): ?>
                                <tr class="<?= $row['status'] == 'belum_dibaca' ? 'table-warning' : '' ?>">
                                    <td><?= $row['id'] ?></td>
                                    <td><?= htmlspecialchars($row['nama']) ?></td>
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                    <td><?= htmlspecialchars($row['subjek']) ?></td>
                                    <td>
                                        <?php if($row['status'] == 'belum_dibaca'): ?>
                                            <span class="badge bg-warning">Belum Dibaca</span>
                                        <?php elseif($row['status'] == 'dibalas'): ?>
                                            <span class="badge bg-success">Dibalas</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Dibaca</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= date('d/m/Y H:i', strtotime($row['tanggal_kirim'])) ?></td>
                                    <td>
                                        <a href="pesan.php?detail=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Detail</a>
                                        <a href="pesan.php?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
                
                <!-- Detail Pesan -->
                <?php if($detail): ?>
                    <div class="card mt-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Detail Pesan</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Nama:</strong> <?= htmlspecialchars($detail['nama']) ?></p>
                            <p><strong>Email:</strong> <?= htmlspecialchars($detail['email']) ?></p>
                            <p><strong>Subjek:</strong> <?= htmlspecialchars($detail['subjek']) ?></p>
                            <p><strong>Pesan:</strong></p>
                            <div class="p-3 bg-light rounded"><?= nl2br(htmlspecialchars($detail['pesan'])) ?></div>
                            
                            <?php if($detail['balasan']): ?>
                                <hr>
                                <p><strong>Balasan Anda:</strong></p>
                                <div class="p-3 bg-success bg-opacity-10 rounded"><?= nl2br(htmlspecialchars($detail['balasan'])) ?></div>
                            <?php endif; ?>
                            
                            <hr>
                            <form method="POST">
                                <input type="hidden" name="pesan_id" value="<?= $detail['id'] ?>">
                                <div class="mb-3">
                                    <label class="form-label">Balasan</label>
                                    <textarea name="balasan" class="form-control" rows="4" placeholder="Tulis balasan..."></textarea>
                                </div>
                                <button type="submit" name="balas_pesan" class="btn btn-success">Kirim Balasan</button>
                                <a href="pesan.php" class="btn btn-secondary">Kembali</a>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
</body>
</html>