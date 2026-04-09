<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['username']) || $_SESSION['level'] != 'petugas'){
    header("Location: login.php"); exit;
}

if(isset($_GET['id']) && isset($_GET['action'])){
    $id = $_GET['id'];
    $action = $_GET['action'];

    if($action == 'setujui'){
        mysqli_query($koneksi, "UPDATE peminjaman SET status='Dipinjam' WHERE id_peminjaman='$id'");
    } elseif($action == 'tolak'){
        mysqli_query($koneksi, "UPDATE peminjaman SET status='Ditolak' WHERE id_peminjaman='$id'");
    }

    header("Location: halaman_petugas.php");
    exit;
} else {
    echo "ID peminjaman atau aksi tidak ditemukan!";
}
?>