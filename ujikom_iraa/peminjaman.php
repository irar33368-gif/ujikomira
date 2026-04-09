<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login.php");
    exit;
}

// Logika Persetujuan
if (isset($_GET['aksi']) && $_GET['aksi'] == 'setujui') {
    $id_p = $_GET['id'];
    $detail = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman='$id_p'");
    $data = mysqli_fetch_assoc($detail);
    $id_alat = $data['alat_id'];
    $jml = $data['jumlah'];

    mysqli_query($koneksi, "UPDATE peminjaman SET status='disetujui' WHERE id_peminjaman='$id_p'");
    mysqli_query($koneksi, "UPDATE alat SET stok = stok - $jml WHERE id='$id_alat'");

    echo "<script>alert('Berhasil disetujui!'); window.location='peminjaman.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman - OutdoorKit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root { 
            --sidebar-green: #143616; /* Hijau Tua untuk Sidebar */
            --primary-green: #2e7d32; /* Hijau Utama */
            --accent-green: #4caf50;  /* Hijau Terang */
            --bg-light: #f1f8e9;      /* Background Hijau Sangat Muda */
            --sidebar-width: 260px; 
        }

        body { 
            background-color: var(--bg-light); 
            font-family: 'Poppins', sans-serif; 
            margin: 0; 
        }

        /* --- STYLING SIDEBAR (SINKRON DENGAN CODE KAMU) --- */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-green);
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            padding: 20px 0;
            z-index: 100;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
        }
        
        .sidebar h4 { color: white; }
        
        .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 12px 25px;
            display: block;
            text-decoration: none;
            transition: 0.3s;
            font-size: 14px;
        }

        .nav-link:hover { 
            background: rgba(255,255,255,0.1); 
            color: #ffc107; /* Tetap kuning sedikit agar kontras */
            padding-left: 30px;
        }

        .nav-link.text-danger:hover { background: rgba(220, 53, 69, 0.2); }

        /* --- MAIN CONTENT --- */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 40px;
            min-height: 100vh;
        }

        .header-title {
            color: var(--sidebar-green);
            border-bottom: 3px solid var(--accent-green);
            display: inline-block;
            padding-bottom: 5px;
            margin-bottom: 25px;
        }

        .card-custom {
            background: white;
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        /* --- TABLE STYLE --- */
        .table thead { 
            background-color: var(--primary-green); 
            color: white; 
        }
        
        .table thead th { 
            padding: 15px; 
            font-weight: 500; 
            border: none;
        }

        .table tbody tr:hover {
            background-color: #f9fff9;
        }

        .table tbody td { 
            padding: 15px; 
            vertical-align: middle; 
            border-bottom: 1px solid #eee;
        }

        /* --- STATUS & BUTTONS --- */
        .badge-status {
            padding: 7px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 500;
        }

        .btn-approve {
            background-color: var(--primary-green);
            color: white;
            border: none;
            padding: 8px 18px;
            border-radius: 10px;
            font-size: 13px;
            transition: 0.3s;
            text-decoration: none;
        }

        .btn-approve:hover {
            background-color: var(--accent-green);
            color: white;
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.3);
            transform: translateY(-2px);
        }

        @media (max-width: 992px) {
            .sidebar { left: -100%; }
            .main-content { margin-left: 0; padding: 20px; }
        }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <h2 class="fw-bold header-title">Transaksi Peminjaman</h2>
        
        <div class="card-custom">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Peminjam</th>
                            <th>Detail Alat</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = mysqli_query($koneksi, "SELECT * FROM peminjaman ORDER BY id_peminjaman DESC");
                        while ($row = mysqli_fetch_assoc($query)) { 
                        ?>
                        <tr>
                            <td>
                                <div class="fw-bold text-dark"><?= $row['username']; ?></div>
                                <small class="text-muted"><i class="bi bi-clock me-1"></i> <?= $row['tanggal_pinjam']; ?></small>
                            </td>
                            <td>
                                <div class="text-dark"><?= $row['alat']; ?></div>
                                <small class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">
                                    <?= $row['jumlah']; ?> unit
                                </small>
                            </td>
                            <td class="fw-bold" style="color: var(--primary-green);">
                                Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?>
                            </td>
                            <td>
                                <?php if($row['status'] == 'pending'): ?>
                                    <span class="badge-status bg-warning bg-opacity-10 text-dark">
                                        <i class="bi bi-hourglass-split me-1"></i> Menunggu
                                    </span>
                                <?php else: ?>
                                    <span class="badge-status bg-success bg-opacity-10 text-success">
                                        <i class="bi bi-check-circle-fill me-1"></i> Disetujui
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if($row['status'] == 'pending'): ?>
                                    <a href="peminjaman.php?aksi=setujui&id=<?= $row['id_peminjaman']; ?>" 
                                       class="btn-approve"
                                       onclick="return confirm('Konfirmasi persetujuan transaksi ini?')">
                                        <i class="bi bi-check-lg me-1"></i> Setujui
                                    </a>
                                <?php else: ?>
                                    <div class="text-success small fw-bold">
                                        <i class="bi bi-patch-check-fill fs-5"></i><br>Confirmed
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>