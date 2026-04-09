<?php
session_start();
include "koneksi.php";

// cek login petugas
if(!isset($_SESSION['username']) || $_SESSION['level'] != 'petugas'){
    header("Location: login.php");
    exit;
}

// ambil semua peminjaman
$data = mysqli_query($koneksi, "
    SELECT p.*, u.nama AS nama_peminjam, a.nama_alat
    FROM peminjaman p
    JOIN user u ON p.id_user = u.id
    JOIN alat a ON p.alat_id = a.id_alat
    ORDER BY p.id_peminjaman DESC
");

if(!$data){
    die("Query Error: ". mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Peminjaman Semua Peminjam</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
/* CSS untuk halaman laporan */
body {
    font-family: 'Poppins', sans-serif;
    background: #f4f6f9;
    padding: 30px;
}
.container {
    max-width: 1200px;
    margin: auto;
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}
h2 {
    text-align: center;
    color: #2e7d32;
    margin-bottom: 25px;
}
.table {
    width: 100%;
    border-collapse: collapse;
}
.table th {
    background: #2e7d32;
    color: #fff;
    padding: 12px;
    text-align: center;
}
.table td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}
.btn {
    border-radius: 5px;
    padding: 8px 16px;
    font-weight: 500;
    margin-right: 10px;
    text-decoration: none;
    color: #fff;
}
.btn-primary { background-color: #4caf50; border: none; }
.btn-primary:hover { opacity: 0.9; }
.btn-secondary { background-color: #1976d2; border: none; }
.btn-secondary:hover { opacity: 0.9; }
@media print {
    .btn { display: none; }
}
</style>
</head>
<body>
<div class="container">
    <h2>Laporan Peminjaman Semua Peminjam</h2>
    <button class="btn btn-primary mb-3" onclick="window.print()">Cetak Laporan</button>
    <a href="halaman_petugas.php" class="btn btn-secondary mb-3">Kembali Dashboard</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Alat</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Lama (hari)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php $no = 1; while($row = mysqli_fetch_assoc($data)): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['nama_peminjam']); ?></td>
                <td><?= htmlspecialchars($row['nama_alat']); ?></td>
                <td><?= htmlspecialchars($row['tanggal_pinjam']); ?></td>
                <td><?= htmlspecialchars($row['tanggal_kembali']); ?></td>
                <td><?= htmlspecialchars($row['lama']); ?></td>
                <td><?= htmlspecialchars(ucfirst($row['status'])); ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>