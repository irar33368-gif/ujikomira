<?php
session_start();
include "koneksi.php";

// Proteksi: Hanya petugas yang boleh akses file ini
if(!isset($_SESSION['username']) || $_SESSION['level'] != 'petugas'){
    header("Location: login.php"); exit;
}

if(isset($_GET['id'])){
    $id = $_GET['id'];

    // Proses hapus data
    $query = mysqli_query($koneksi, "DELETE FROM peminjaman WHERE id_peminjaman = '$id'");

    if($query){
        echo "<script>
                alert('Data berhasil dihapus dari riwayat.');
                window.location='halaman_petugas.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus data.');
                window.location='halaman_petugas.php';
              </script>";
    }
} else {
    header("Location: halaman_petugas.php");
}
?>