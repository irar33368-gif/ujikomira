<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['username']) || $_SESSION['level'] != 'peminjam'){
    header("Location: login.php"); exit;
}

$username = $_SESSION['username'];
$query = "SELECT * FROM peminjaman WHERE username='$username' ORDER BY id_peminjaman DESC";
$data = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>My Orders - OutdoorKit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary-green: #064e3b;
            --soft-bg: #f8fafc;
            --border-color: #f1f5f9;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--soft-bg);
            color: #334155;
            -webkit-font-smoothing: antialiased;
        }

        /* Navbar Minimalis */
        .navbar {
            background: rgba(255, 255, 255, 0.9) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-color);
            padding: 1rem 0;
        }
        .navbar-brand { font-weight: 800; color: var(--primary-green) !important; font-size: 1.4rem; }
        .navbar-brand span { color: #fbbf24; }

        /* Container & Header */
        .main-content { margin-top: 40px; margin-bottom: 60px; }
        .header-title { font-weight: 800; letter-spacing: -0.5px; color: #0f172a; }

        /* Tabel Container */
        .table-wrapper {
            background: #ffffff;
            border-radius: 24px;
            padding: 10px;
            border: 1px solid var(--border-color);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.02);
        }

        .table { margin-bottom: 0; }
        .table thead th {
            background: #fcfcfd;
            border-bottom: 1px solid var(--border-color);
            color: #64748b;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 1.5rem 1rem;
        }

        .table tbody td {
            padding: 1.5rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f8fafc;
            font-size: 0.9rem;
        }

        /* Status Styling */
        .badge-status {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .bg-pending { background: #fffbeb; color: #92400e; }
        .bg-disetujui { background: #f0fdf4; color: #166534; }
        .bg-ditolak { background: #fef2f2; color: #991b1b; }

        /* Button Styling */
        .btn-action-cancel {
            color: #ef4444;
            background: #fff;
            border: 1px solid #fee2e2;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 0.8rem;
            transition: all 0.2s;
        }
        .btn-action-cancel:hover {
            background: #ef4444;
            color: white;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
        }

        .btn-add-new {
            background: var(--primary-green);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 10px 24px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: 0.3s;
        }
        .btn-add-new:hover { background: #032f24; color: #fbbf24; transform: translateY(-2px); }

        .alat-name { font-weight: 700; color: #0f172a; margin-bottom: 2px; }
        .alat-sub { color: #94a3b8; font-size: 0.8rem; }
    </style>
</head>
<body>

<nav class="navbar sticky-top">
    <div class="container">
        <a class="navbar-brand" href="daftar_alat.php">OUTDOOR<span>KIT</span></a>
        <div class="d-flex align-items-center gap-4">
            <a href="logout.php" class="text-danger text-decoration-none small fw-bold">Keluar</a>
        </div>
    </div>
</nav>

<div class="container main-content">
    <div class="row mb-5 align-items-center">
        <div class="col-md-8 text-center text-md-start">
            <h2 class="header-title mb-1">Riwayat Peminjaman</h2>
            <p class="text-muted mb-0">Pantau semua aktivitas sewa peralatan camping Anda.</p>
        </div>
        <div class="col-md-4 text-center text-md-end mt-3 mt-md-0">
            <a href="daftar_alat.php" class="btn btn-add-new shadow-sm">
                <i class="bi bi-plus-lg me-2"></i> Sewa Alat Baru
            </a>
        </div>
    </div>

    <div class="table-wrapper">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th class="ps-4">Item Unit</th>
                        <th>Waktu Sewa</th>
                        <th>Total Pembayaran</th>
                        <th class="text-center">Status</th>
                        <th class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($data) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($data)): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="alat-name"><?= htmlspecialchars($row['alat']); ?></div>
                                <div class="alat-sub"><?= $row['jumlah']; ?> Unit dipesan</div>
                            </td>
                            <td>
                                <div class="fw-semibold"><?= date('d M Y', strtotime($row['tanggal_pinjam'])); ?></div>
                                <div class="text-muted small">Durasi: <?= $row['lama_sewa']; ?> Hari</div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></div>
                            </td>
                            <td class="text-center">
                                <?php 
                                    $s = $row['status'];
                                    $class = ($s == 'pending') ? 'bg-pending' : (($s == 'disetujui') ? 'bg-disetujui' : 'bg-ditolak');
                                    $icon = ($s == 'pending') ? 'bi-hourglass-split' : (($s == 'disetujui') ? 'bi-check-circle-fill' : 'bi-x-circle-fill');
                                ?>
                                <span class="badge-status <?= $class; ?>">
                                    <i class="bi <?= $icon; ?>"></i> <?= ucfirst($s); ?>
                                </span>
                            </td>
                            <td class="text-center pe-4">
                                <?php if($s == 'pending'): ?>
                                    <a href="hapus_peminjaman.php?id=<?= $row['id_peminjaman']; ?>" 
                                       class="btn-action-cancel text-decoration-none" 
                                       onclick="return confirm('Batalkan pesanan ini?')">
                                        Batalkan
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted small fw-medium">No Action</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-3 opacity-25"></i>
                                Belum ada riwayat pesanan.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>