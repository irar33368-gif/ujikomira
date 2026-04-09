<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("location:login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: alat.php?message=ID tidak ditemukan");
    exit();
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);

$query = "DELETE FROM alat WHERE id_alat = '$id'";

if (mysqli_query($koneksi, $query)) {
    header("Location: alat.php?message=Alat berhasil dihapus");
} else {
    header("Location: alat.php?message=Gagal menghapus alat");
}

exit();
?>
