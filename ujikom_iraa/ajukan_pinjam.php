<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['username']) || $_SESSION['level'] != 'peminjam'){
    header("Location: login.php"); exit;
}

if(isset($_GET['id'])){
    $alat_id = $_GET['id'];
    $username = $_SESSION['username'];

    // Ambil data alat
    $alat = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM alat WHERE id_alat='$alat_id'"));
    $jumlah = 1;
    $tanggal_pinjam = date('Y-m-d');
    $tanggal_kembali = date('Y-m-d', strtotime('+3 days'));
    $lama_sewa = 3;
    $harga_per_hari = $alat['harga_per_hari'];
    $total_harga = $jumlah * $harga_per_hari * $lama_sewa;

    if($alat['stok'] < $jumlah) die("Stok tidak cukup!");

    // Kurangi stok
    mysqli_query($koneksi, "UPDATE alat SET stok = stok - $jumlah WHERE id_alat='$alat_id'");

    // Simpan peminjaman
    $sql = "INSERT INTO peminjaman(id_user, alat_id, username, alat, tanggal_pinjam, tanggal_kembali, jumlah, lama_sewa, harga_per_hari, total_harga, status, created_at)
            VALUES('{$_SESSION['id_user']}','$alat_id','$username','{$alat['nama_alat']}','$tanggal_pinjam','$tanggal_kembali','$jumlah','$lama_sewa','$harga_per_hari','$total_harga','Menunggu',NOW())";
    if(!mysqli_query($koneksi,$sql)) die("Gagal simpan peminjaman: ".mysqli_error($koneksi));

    header("Location: halaman_peminjam.php"); exit;
}
?>