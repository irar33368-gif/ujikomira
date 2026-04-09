<?php
session_start();
include 'koneksi.php';

// Proteksi Admin
if(!isset($_SESSION['username']) || $_SESSION['level'] != 'admin'){ 
    header("location:login.php"); exit(); 
}

/// Query Versi Aman (Pastikan nama kolom di tabel user adalah 'id' dan di alat adalah 'id_alat')
$query = "SELECT peminjaman.*, user.username, alat.nama_alat 
          FROM peminjaman, user, alat 
          WHERE peminjaman.id_user = user.id 
          AND peminjaman.id_alat = alat.id_alat 
          AND peminjaman.status = 'kembali' 
          ORDER BY peminjaman.id_peminjaman DESC";

$data = mysqli_query($koneksi, $query);


if (!$data) {
    die("Duh, masih error! Pesan dari MySQL: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pengembalian - OutdoorKit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { background: #f4f7f6; font-family: 'Poppins', sans-serif; display: flex; }
        .main { flex: 1; margin-left: 260px; padding: 40px; width: calc(100% - 260px); }
        .card-custom { background: white; padding: 25px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .table thead { background: #1b5e20; color: white; }
        @media (max-width: 992px) { .main { margin-left: 0; width: 100%; } }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="main">
        <h2 class="fw-bold mb-4" style="color: #1b5e20;">Data Pengembalian Alat</h2>
        
        <div class="card-custom">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Peminjam</th>
                            <th>Alat & Jumlah</th>
                            <th>Tanggal Sewa</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while($row = mysqli_fetch_assoc($data)): 
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td>
                                <strong><?= htmlspecialchars($row['username']); ?></strong><br>
                                <small class="text-muted">ID: #<?= $row['id_user']; ?></small>
                            </td>
                            <td>
                                <?= htmlspecialchars($row['nama_alat']); ?><br>
                                <small class="text-muted"><?= $row['jumlah']; ?> Unit</small>
                            </td>
                            <td><?= date('d M Y', strtotime($row['tanggal_pinjam'])); ?></td>
                            <td><span class="badge bg-success px-3 rounded-pill">KEMBALI</span></td>
                            <td class="text-center">
                                <a href="hapus_pengembalian.php?id=<?= $row['id_peminjaman']; ?>" 
                                   class="btn btn-sm btn-outline-danger" 
                                   onclick="return confirm('Hapus data riwayat ini?')">
                                   <i class="bi bi-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>

                        <?php if(mysqli_num_rows($data) == 0): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Belum ada data pengembalian.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>