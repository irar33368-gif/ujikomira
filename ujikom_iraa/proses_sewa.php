<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['username']) || $_SESSION['level'] != 'peminjam'){
    header("Location: login.php"); exit;
}

$username = $_SESSION['username'];
$alat_id = $_POST['alat'];
$jumlah = $_POST['jumlah'];
$lama = $_POST['lama'];

$tanggal_pinjam = date('Y-m-d');
$tanggal_kembali = date('Y-m-d', strtotime("+$lama days"));

// simpan ke database
mysqli_query($koneksi, "
    INSERT INTO peminjaman 
    (username, alat_id, tanggal_pinjam, tanggal_kembali, jumlah, status) 
    VALUES 
    ('$username', '$alat_id', '$tanggal_pinjam', '$tanggal_kembali', '$jumlah', 'menunggu')
");

header("Location: halaman_peminjam.php");
exit;
?>