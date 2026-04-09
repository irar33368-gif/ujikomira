<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['username']) || $_SESSION['level'] != 'peminjam'){
    header("Location: login.php"); exit;
}

$username = $_SESSION['username'];
$data = mysqli_query($koneksi, "
    SELECT p.*, a.nama_alat 
    FROM peminjaman p
    JOIN alat a ON p.alat_id = a.id_alat
    WHERE p.username='$username'
    ORDER BY p.id_peminjaman DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Peminjam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<div class="container">
<h2 class="text-center text-success mb-4">Peminjaman Saya</h2>

<div class="mb-3 d-flex justify-content-center gap-2">
    <a href="daftar_alat.php" class="btn btn-success">+ Pinjam Alat</a>
    <a href="cetak_laporan_peminjam.php" class="btn btn-secondary">Cetak Laporan</a>
</div>

<table class="table table-bordered table-striped text-center bg-white shadow">
<tr>
    <th>Nama Alat</th>
    <th>Tanggal Pinjam</th>
    <th>Tanggal Kembali</th>
    <th>Jumlah</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
<?php while($row = mysqli_fetch_assoc($data)): ?>
<tr>
    <td><?= htmlspecialchars($row['nama_alat']); ?></td>
    <td><?= htmlspecialchars($row['tanggal_pinjam']); ?></td>
    <td><?= htmlspecialchars($row['tanggal_kembali']); ?></td>
    <td><?= htmlspecialchars($row['jumlah']); ?></td>
    <td><?= $row['status']; ?></td>
    <td>
        <?php if($row['status'] == 'Dipinjam'): ?>
            <a href="kembalikan.php?id=<?= $row['id_peminjaman']; ?>" class="btn btn-primary">Kembalikan</a>
        <?php else: echo "-"; endif; ?>
    </td>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>