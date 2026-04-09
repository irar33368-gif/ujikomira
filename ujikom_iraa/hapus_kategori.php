<?php
session_start();
include 'koneksi.php';

// Cek login admin
if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("location:login.php");
    exit();
}

// Ambil ID dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Cek ID valid
if ($id > 0) {

    // Optional: cek dulu apakah data ada
    $cek = mysqli_query($koneksi, "SELECT * FROM kategori WHERE id_kategori = $id");

    if(mysqli_num_rows($cek) > 0){
        // Hapus data
        mysqli_query($koneksi, "DELETE FROM kategori WHERE id_kategori = $id");
    }
}

// Kembali ke halaman kategori
header("Location: kategori.php");
exit;
?>