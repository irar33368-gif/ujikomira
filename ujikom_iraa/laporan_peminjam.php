<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['username'])){
    header("Location: login_page.php");
    exit;
}

$username = $_SESSION['username'];

$data = mysqli_query($koneksi,"
SELECT * FROM peminjaman 
WHERE username='$username'
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .btn { display: none; }
        }
    </style>
</head>
<body class="p-4">

<div class="container">
    <h2>Laporan Peminjaman</h2>
    <p>Nama Peminjam: <strong><?= $username ?></strong></p>

    <table class="table table-bordered">
        <thead class="table-success">
            <tr>
                <th>No</th>
                <th>Alat</th>
                <th>Tanggal</th>
                <th>Lama (hari)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php if(mysqli_num_rows($data)>0): $no=1; ?>
            <?php while($row=mysqli_fetch_assoc($data)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['alat'] ?></td>
                <td><?= $row['tanggal'] ?></td>
                <td><?= $row['lama'] ?></td>
                <td><?= $row['status'] ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" class="text-center">Belum ada peminjaman</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

    <button class="btn btn-primary" onclick="window.print()">Cetak Laporan</button>
    <a href="peminjam.php" class="btn btn-secondary">Kembali</a>
</div>

</body>
</html>
