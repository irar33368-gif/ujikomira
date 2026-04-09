<?php
session_start();
include 'koneksi.php';

$id = $_GET['id'];
$admin = $_SESSION['username'];

// Hapus data dari tabel peminjaman
$query = mysqli_query($koneksi, "DELETE FROM peminjaman WHERE id_peminjaman = '$id'");

if($query){
    // Catat ke LOG AKTIVITAS (Wajib buat tugas kamu!)
    mysqli_query($koneksi, "INSERT INTO log_aktivitas (aktivitas, tanggal) VALUES ('Admin $admin menghapus riwayat pengembalian ID: $id', NOW())");
    
    header("location:pengembalian.php?pesan=terhapus");
}
?>