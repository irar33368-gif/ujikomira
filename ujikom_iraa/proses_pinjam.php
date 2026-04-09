<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];

// Ambil data dari FORM di halaman_peminjam.php
$alat_id     = $_POST['alat_id'];
$tgl_pinjam  = $_POST['tanggal_pinjam'];
$tgl_kembali = $_POST['tanggal_kembali'];
$jumlah      = $_POST['jumlah'];

// 1. Ambil data User (untuk dapat ID-nya)
$user = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username'"));
$id_user = $user['id_user'];

// 2. Ambil data Alat (untuk dapat Nama Alat dan Harga)
$query_alat = mysqli_query($koneksi, "SELECT * FROM alat WHERE id_alat='$alat_id'");
$alat = mysqli_fetch_assoc($query_alat);
$nama_alat = $alat['nama_alat']; // <--- Ini penting agar muncul di tabel petugas

// 3. Validasi stok
if($jumlah > $alat['stok']){
    echo "<script>alert('Stok tidak cukup!'); window.history.back();</script>";
    exit;
}

// 4. Hitung Lama Sewa & Total Harga
$start = new DateTime($tgl_pinjam);
$end   = new DateTime($tgl_kembali);
$lama  = $start->diff($end)->days;

if($lama < 1) $lama = 1; // Minimal sewa 1 hari

$total = $lama * $alat['harga_per_hari'] * $jumlah;

// 5. SIMPAN (Pastikan kolom-kolom ini sesuai dengan yang dipanggil di Dashboard Petugas)
$query_simpan = "INSERT INTO peminjaman 
    (id_user, username, alat, jumlah, tanggal_pinjam, tanggal_kembali, lama_sewa, total_harga, status) 
    VALUES 
    ('$id_user', '$username', '$nama_alat', '$jumlah', '$tgl_pinjam', '$tgl_kembali', '$lama', '$total', 'pending')";

if(mysqli_query($koneksi, $query_simpan)) {
    echo "<script>alert('Berhasil mengajukan pinjaman!'); window.location='halaman_peminjam.php';</script>";
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>