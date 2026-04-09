<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Ambil data peminjaman dari file JSON atau database
$file = 'data_peminjaman.json';  // Ganti dengan file atau query database jika perlu
$data = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

// Filter status peminjaman
$peminjamanDisetujui = [];
$peminjamanDikembalikan = [];
foreach ($data as $row) {
    if (strtolower($row['status']) == 'disetujui') {
        $peminjamanDisetujui[] = $row;
    } elseif (strtolower($row['status']) == 'dikembalikan') {
        $peminjamanDikembalikan[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<div class="container">
    <h2 class="mb-4">Kelola Peminjaman</h2>
    <a href="dashboard_admin.php" class="btn btn-secondary mb-3">Kembali ke Dashboard</a>

    <!-- Tabel Peminjaman Disetujui -->
    <h3>Peminjaman Disetujui</h3>
    <table class="table table-bordered table-striped">
        <thead class="table-success">
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Alat</th>
                <th>Tanggal</th>
                <th>Lama (hari)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php if (count($peminjamanDisetujui) == 0): ?>
            <tr><td colspan="6" class="text-center">Tidak ada peminjaman disetujui</td></tr>
        <?php else: ?>
            <?php foreach ($peminjamanDisetujui as $index => $row): ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= htmlspecialchars($row['alat']) ?></td>
                <td><?= htmlspecialchars($row['tanggal']) ?></td>
                <td><?= htmlspecialchars($row['lama']) ?></td>
                <td><?= $row['status'] ?></td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>

    <!-- Tabel Peminjaman Dikembalikan -->
    <h3>Peminjaman Dikembalikan</h3>
    <table class="table table-bordered table-striped">
        <thead class="table-success">
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Alat</th>
                <th>Tanggal</th>
                <th>Lama (hari)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php if (count($peminjamanDikembalikan) == 0): ?>
            <tr><td colspan="6" class="text-center">Tidak ada peminjaman yang dikembalikan</td></tr>
        <?php else: ?>
            <?php foreach ($peminjamanDikembalikan as $index => $row): ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= htmlspecialchars($row['alat']) ?></td>
                <td><?= htmlspecialchars($row['tanggal']) ?></td>
                <td><?= htmlspecialchars($row['lama']) ?></td>
                <td><?= $row['status'] ?></td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
