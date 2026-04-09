<?php
// koneksi.php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "userr"; 

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Tambahan agar mendukung karakter unik/emoticon jika ada
mysqli_set_charset($koneksi, 'utf8mb4');
?>