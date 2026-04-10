<?php
include "../config/koneksi.php";

// header excel
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=laporan_pesanan.xls");

?>

<h3>Laporan Data Pembelian</h3>

<table border="1">
    <tr>
        <th>No</th>
        <th>User</th>
        <th>Total</th>
        <th>Metode</th>
        <th>Status</th>
    </tr>

<?php
$no = 1;
$data = mysqli_query($conn, "
    SELECT pesanan.*, users.nama 
    FROM pesanan 
    JOIN users ON pesanan.user_id = users.id
");

while($d = mysqli_fetch_assoc($data)){
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $d['nama']; ?></td>
    <td><?= $d['total']; ?></td>
    <td><?= $d['metode']; ?></td>
    <td><?= $d['status']; ?></td>
</tr>
<?php } ?>

</table>