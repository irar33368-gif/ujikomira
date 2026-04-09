<?php
session_start(); // Wajib ada untuk mengambil session username
include "koneksi.php";

// 1. Pastikan user sudah login
if(!isset($_SESSION['username'])){
    header("Location: login.php"); exit;
}

$id = $_GET['id'];
$username_login = $_SESSION['username']; // Ambil siapa yang lagi login

// 2. Tambahkan check 'username' di Query agar tidak bisa hapus punya orang lain
$cek = mysqli_query($koneksi, "SELECT status FROM peminjaman WHERE id_peminjaman='$id' AND username='$username_login'");
$data = mysqli_fetch_assoc($cek);

if($data) {
    if($data['status'] == 'pending'){
        // 3. Proses Hapus
        mysqli_query($koneksi, "DELETE FROM peminjaman WHERE id_peminjaman='$id'");
        echo "<script>alert('Peminjaman berhasil dibatalkan.'); window.location='halaman_peminjam.php';</script>";
    } else {
        echo "<script>alert('Gagal! Pesanan sudah diproses petugas (Disetujui/Ditolak)'); window.location='halaman_peminjam.php';</script>";
    }
} else {
    // Jika ID tidak ditemukan atau ID tersebut milik user lain
    echo "<script>alert('Data tidak ditemukan atau Anda tidak memiliki akses!'); window.location='halaman_peminjam.php';</script>";
}
?>