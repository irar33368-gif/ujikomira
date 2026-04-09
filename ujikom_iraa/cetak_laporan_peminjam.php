<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['username']) || $_SESSION['level'] != 'peminjam'){
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];

// Ambil data peminjaman milik user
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
    <title>Laporan Peminjaman Saya</title>
    <style>
        body { font-family: Arial; }
        h2 { text-align:center; }
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid black; padding:10px; text-align:center; }
        th { background:#2e7d32; color:white; }
    </style>
</head>
<body>

<h2>Laporan Peminjaman Saya</h2>
<p>Username: <b><?= $username; ?></b></p>

<table>
<tr>
    <th>No</th>
    <th>Nama Alat</th>
    <th>Tanggal Pinjam</th>
    <th>Tanggal Kembali</th>
    <th>Jumlah</th>
    <th>Status</th>
</tr>

<?php $no=1; while($row = mysqli_fetch_assoc($data)): ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nama_alat']; ?></td>
    <td><?= $row['tanggal_pinjam']; ?></td>
    <td><?= $row['tanggal_kembali']; ?></td>
    <td><?= $row['jumlah']; ?></td>
    <td><?= $row['status']; ?></td>
</tr>
<?php endwhile; ?>

</table>

<script>
window.print();
</script>

</body>
</html>