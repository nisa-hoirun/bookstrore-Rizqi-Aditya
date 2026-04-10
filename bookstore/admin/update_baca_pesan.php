<?php
include "../config/koneksi.php";

if(isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    mysqli_query($conn, "UPDATE pesan SET status = 'sudah_dibaca', tanggal_baca, = NOW() WHERE id = $id AND status = 'belum_dibaca'");
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}
?>