<?php
include "koneksi.php";
$id = $_GET['id'];

$update = mysqli_query($koneksi, "UPDATE peminjaman SET status='ditolak' WHERE id_peminjaman='$id'");

if($update){
    echo "<script>alert('Peminjaman telah ditolak'); window.location='halaman_petugas.php';</script>";
}
?>