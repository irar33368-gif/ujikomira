<?php
session_start();
include "koneksi.php";

// 1. Proteksi Halaman Petugas
if(!isset($_SESSION['username']) || $_SESSION['level'] != 'petugas'){
    header("Location: login.php"); exit;
}

// 2. Ambil data untuk Statistik Ringkas
$total_masuk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman"))['total'];
$total_pending = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman WHERE status='pending'"))['total'];

// 3. Ambil semua data peminjaman
$query = "SELECT * FROM peminjaman ORDER BY id_peminjaman DESC";
$data = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - OutdoorKit</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --admin-dark: #0f172a;
            --admin-green: #059669;
            --admin-bg: #f8fafc;
        }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: var(--admin-bg); 
            color: #1e293b;
        }

        /* Navbar */
        .navbar-admin {
            background: var(--admin-dark);
            padding: 15px 0;
        }

        /* Dashboard Stats */
        .stat-card {
            border: none;
            border-radius: 20px;
            padding: 25px;
            background: white;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }

        /* Table Area */
        .table-area {
            background: white;
            border-radius: 25px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.02);
            border: 1px solid #e2e8f0;
        }

        .table thead th {
            background: #f1f5f9;
            color: #64748b;
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 800;
            letter-spacing: 1px;
            padding: 15px;
            border: none;
        }

        .table tbody td {
            padding: 20px 15px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        /* Status Pills */
        .status-badge {
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: 700;
        }

        /* Custom Buttons */
        .btn-action {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            transition: 0.3s;
        }

        /* --- CSS PRINT --- */
        @media print {
            .no-print { display: none !important; }
            body { background: white; }
            .table-area { box-shadow: none; border: 1px solid #000; padding: 0; }
            .table thead th { background: #eee !important; color: #000; }
            body::before {
                content: "LAPORAN TRANSAKSI OUTDOORKIT";
                display: block; text-align: center; font-weight: 800; font-size: 22px; margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark navbar-admin no-print mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">
            <i class="bi bi-shield-lock-fill me-2 text-success"></i>OUTDOORKIT <span class="text-muted fw-normal">| Petugas</span>
        </a>
        <a href="logout.php" class="btn btn-outline-light btn-sm px-4 rounded-pill">Keluar</a>
    </div>
</nav>

<div class="container mb-5">
    
    <div class="row g-4 mb-5 no-print">
        <div class="col-md-4">
            <div class="stat-card d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 p-3 rounded-4 me-3 text-primary">
                    <i class="bi bi-cart-check fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 small fw-bold">Total Pesanan</h6>
                    <h4 class="fw-800 mb-0"><?= $total_masuk; ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card d-flex align-items-center border-start border-warning border-4">
                <div class="bg-warning bg-opacity-10 p-3 rounded-4 me-3 text-warning">
                    <i class="bi bi-hourglass-split fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 small fw-bold">Menunggu Persetujuan</h6>
                    <h4 class="fw-800 mb-0"><?= $total_pending; ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-4 text-md-end d-flex align-items-center justify-content-md-end">
            <button onclick="window.print()" class="btn btn-dark px-4 py-2 rounded-pill fw-bold">
                <i class="bi bi-printer me-2"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <div class="table-area">
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <h5 class="fw-bold m-0 text-dark">Data Transaksi Terbaru</h5>
            <span class="badge bg-light text-dark border fw-normal p-2">Total: <?= $total_masuk; ?> baris</span>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th class="ps-0">Peminjam</th>
                        <th>Alat & Jumlah</th>
                        <th>Tanggal Sewa</th>
                        <th class="text-end">Total Biaya</th>
                        <th class="text-center">Status</th>
                        <th class="text-end pe-0 no-print">Manajemen</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td class="ps-0">
                            <div class="fw-bold text-dark"><?= htmlspecialchars($row['username']); ?></div>
                            <small class="text-muted">User ID: #0<?= $row['id_user']; ?></small>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark"><?= htmlspecialchars($row['alat']); ?></div>
                            <small class="text-muted"><?= $row['jumlah']; ?> unit</small>
                        </td>
                        <td>
                            <div class="small fw-bold"><?= date('d M Y', strtotime($row['tanggal_pinjam'])); ?></div>
                            <small class="text-muted"><?= $row['lama_sewa']; ?> Hari</small>
                        </td>
                        <td class="text-end fw-800 text-success">
                            Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?>
                        </td>
                        <td class="text-center">
                            <?php 
                                $s = $row['status'];
                                if($s == 'pending') $badge = 'bg-warning text-dark';
                                elseif($s == 'disetujui') $badge = 'bg-success text-white';
                                else $badge = 'bg-danger text-white';
                            ?>
                            <span class="status-badge <?= $badge; ?>"><?= strtoupper($s); ?></span>
                        </td>
                        <td class="text-end pe-0 no-print">
                            <div class="d-flex justify-content-end gap-2">
                                <?php if($row['status'] == 'pending'): ?>
                                    <a href="setujui.php?id=<?= $row['id_peminjaman']; ?>" class="btn-action btn btn-success" title="Setujui">
                                        <i class="bi bi-check-lg"></i>
                                    </a>
                                    <a href="tolak.php?id=<?= $row['id_peminjaman']; ?>" class="btn-action btn btn-danger" title="Tolak">
                                        <i class="bi bi-x-lg"></i>
                                    </a>
                                <?php else: ?>
                                    <a href="hapus_peminjaman_petugas.php?id=<?= $row['id_peminjaman']; ?>" 
                                       class="btn-action btn btn-outline-secondary" 
                                       title="Hapus Riwayat"
                                       onclick="return confirm('Hapus data ini dari riwayat?')">
                                        <i class="bi bi-trash3"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>