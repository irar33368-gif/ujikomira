<?php
session_start();
include "koneksi.php";

// cek login petugas
if(!isset($_SESSION['username']) || $_SESSION['level'] != 'petugas'){
    header("Location: login.php");
    exit;
}

// aksi setujui atau tolak
if(isset($_GET['aksi'], $_GET['id'])){
    $id = (int)$_GET['id'];
    $cek = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman = $id");
    $peminjaman = mysqli_fetch_assoc($cek);

    if(!$peminjaman){ die("Peminjaman tidak ditemukan"); }

    if($_GET['aksi'] == 'setujui'){
        mysqli_query($koneksi, "UPDATE peminjaman SET status='disetujui' WHERE id_peminjaman=$id");
        mysqli_query($koneksi, "UPDATE alat SET stok = stok - {$peminjaman['jumlah']}, status='Dipinjam' WHERE id_alat={$peminjaman['alat_id']}");
    } elseif($_GET['aksi'] == 'tolak'){
        mysqli_query($koneksi, "UPDATE peminjaman SET status='ditolak' WHERE id_peminjaman=$id");
    }

    header("Location: crud_petugas.php");
    exit;
}

// ambil data peminjaman
$data = mysqli_query($koneksi, "
    SELECT p.*, a.nama_alat, u.nama AS nama_peminjam
    FROM peminjaman p
    JOIN alat a ON p.alat_id = a.id_alat
    JOIN user u ON p.id_user = u.id
    ORDER BY p.id_peminjaman DESC
");

if(!$data){ die("Query Error: ". mysqli_error($koneksi)); }
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Kelola Peminjaman - Petugas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: Arial, sans-serif; background: #f9f9f9; padding: 20px; }
.container { max-width: 1000px; margin: auto; background: #fff; padding: 20px; border-radius:8px; }
h2 { text-align: center; margin-bottom: 20px; }
table { width: 100%; border-collapse: collapse; }
th, td { padding: 8px 10px; text-align: center; border: 1px solid #ccc; }
.status { padding: 3px 6px; font-size: 12px; border-radius: 3px; display:inline-block; }
.menunggu { background:#fff3cd; color:#856404; }
.disetujui { background:#d4edda; color:#155724; }
.ditolak { background:#f8d7da; color:#721c24; }
.dikembalikan { background:#cce5ff; color:#004085; }
.btn { padding:4px 8px; margin:2px; font-size:12px; text-decoration:none; color:#fff; border-radius:3px; }
.btn-success { background:#28a745; }
.btn-danger { background:#dc3545; }
.btn-secondary { background:#6c757d; }
</style>
</head>
<body>
<div class="container">
    <h2>Kelola Peminjaman</h2>
    <a href="halaman_petugas.php" class="btn btn-secondary mb-2">← Kembali Dashboard</a>
    <table class="table table-striped mt-2">
        <tr>
            <th>Peminjam</th>
            <th>Alat</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th>Jumlah</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($data)): ?>
        <tr>
            <td><?= htmlspecialchars($row['nama_peminjam']); ?></td>
            <td><?= htmlspecialchars($row['nama_alat']); ?></td>
            <td><?= htmlspecialchars($row['tanggal_pinjam']); ?></td>
            <td><?= htmlspecialchars($row['tanggal_kembali']); ?></td>
            <td><?= htmlspecialchars($row['jumlah']); ?></td>
            <td><span class="status <?= $row['status']; ?>"><?= ucfirst($row['status']); ?></span></td>
            <td>
                <?php if($row['status'] == 'menunggu'): ?>
                    <a class="btn btn-success" href="?aksi=setujui&id=<?= $row['id_peminjaman']; ?>">Setujui</a>
                    <a class="btn btn-danger" href="?aksi=tolak&id=<?= $row['id_peminjaman']; ?>">Tolak</a>
                <?php else: echo "-"; endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>