<?php
session_start();
include "koneksi.php";

if(!isset($_GET['id'])){
    exit("ID tidak ada");
}

$id = $_GET['id'];

// Ambil data
$data = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman='$id'");
$row = mysqli_fetch_assoc($data);

if(!$row){
    exit("Data tidak ditemukan");
}

// Cek status
if($row['status'] == 'Dikembalikan'){
    echo "<script>alert('Sudah dikembalikan'); window.location='crud_peminjaman.php';</script>";
    exit;
}

// Update status
mysqli_query($koneksi, "UPDATE peminjaman 
SET status='Dikembalikan' 
WHERE id_peminjaman='$id'");

// Balikin stok
mysqli_query($koneksi, "UPDATE alat 
SET stok = stok + $row[jumlah] 
WHERE id_alat='$row[alat_id]'");

header("Location: crud_peminjaman.php");
?>