<?php
include "koneksi.php";
$id = $_GET['id'];

// Ambil detail peminjaman dulu untuk tahu alat mana dan berapa jumlahnya
$peminjaman = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman='$id'"));
$id_alat = $peminjaman['alat_id'];
$jumlah = $peminjaman['jumlah'];

// 1. Update status peminjaman
$update_status = mysqli_query($koneksi, "UPDATE peminjaman SET status='disetujui' WHERE id_peminjaman='$id'");

// 2. Kurangi stok alat
$update_stok = mysqli_query($koneksi, "UPDATE alat SET stok = stok - $jumlah WHERE id_alat='$id_alat'");

if($update_status && $update_stok){
    echo "<script>alert('Peminjaman disetujui & stok dikurangi'); window.location='halaman_petugas.php';</script>";
}
?>