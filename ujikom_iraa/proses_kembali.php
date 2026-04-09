<?php
session_start();
include 'koneksi.php';

$id_pinjam = $_GET['id'];
$admin = $_SESSION['username'];

// 1. Cari tahu dulu alat apa yang dikembalikan dan berapa jumlahnya
$cek = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman = '$id_pinjam'");
$d = mysqli_fetch_array($cek);
$id_alat = $d['id_alat'];
$jumlah = $d['jumlah'];

// 2. Update status jadi 'kembali'
$u1 = mysqli_query($koneksi, "UPDATE peminjaman SET status = 'kembali' WHERE id_peminjaman = '$id_pinjam'");

// 3. Tambahkan kembali STOK ALATnya
$u2 = mysqli_query($koneksi, "UPDATE alat SET stok = stok + $jumlah WHERE id_alat = '$id_alat'");

// 4. Catat ke Log Aktivitas
mysqli_query($koneksi, "INSERT INTO log_aktivitas (aktivitas, tanggal) VALUES ('Petugas $admin menerima pengembalian ID: $id_pinjam', NOW())");

if($u1 && $u2){
    header("location:pengembalian.php?pesan=sukses");
} else {
    echo "Gagal memproses pengembalian";
}
?>