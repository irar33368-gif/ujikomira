<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['username']) || $_SESSION['level'] != 'peminjam'){
    header("Location: login.php"); exit;
}

$data = mysqli_query($koneksi, "SELECT * FROM alat ORDER BY nama_alat ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog - OutdoorKit</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary: #064e3b; /* Hijau Hutan */
            --accent: #fbbf24;  /* Kuning Api Unggun */
            --bg: #f1f5f9;
        }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: var(--bg); 
            color: #1e293b;
        }

        /* Navbar Modern */
        .navbar {
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .navbar-brand { 
            font-weight: 800; 
            font-size: 1.5rem;
            letter-spacing: -1px;
            color: var(--primary) !important; 
        }

        .navbar-brand span { color: var(--accent); }

        /* Hero Header */
        .hero-header {
            background: linear-gradient(135deg, var(--primary) 0%, #065f46 100%);
            padding: 60px 0;
            color: white;
            border-radius: 0 0 40px 40px;
            margin-bottom: 40px;
            box-shadow: 0 10px 30px rgba(6, 78, 59, 0.2);
        }

        /* Card Styling */
        .card-alat { 
            border: none; 
            border-radius: 24px; 
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
            background: #ffffff;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }

        .card-alat:hover { 
            transform: translateY(-12px); 
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
        }

        .card-icon {
            height: 140px;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
            color: var(--primary);
            border-radius: 18px;
            margin: 10px;
        }

        .price-tag {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--primary);
        }

        .stok-label {
            font-size: 0.8rem;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 50px;
        }

        .btn-rent {
            background: var(--primary);
            color: white;
            border: none;
            font-weight: 700;
            padding: 12px;
            border-radius: 15px;
            transition: 0.3s;
        }

        .btn-rent:hover {
            background: #032f24;
            color: var(--accent);
            transform: scale(1.02);
        }

        .btn-my-orders {
            background: white;
            color: var(--primary);
            font-weight: 700;
            border: 2px solid var(--primary);
        }

        .btn-my-orders:hover {
            background: var(--primary);
            color: white;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top py-3">
    <div class="container">
        <a class="navbar-brand" href="#">OUTDOOR<span>KIT</span></a>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted d-none d-md-inline small">Halo, <b><?= $_SESSION['username']; ?></b></span>
            <a href="halaman_peminjam.php" class="btn btn-my-orders btn-sm rounded-pill px-4">
                <i class="bi bi-bag-heart-fill me-1"></i> Pesanan Saya
            </a>
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-circle" title="Logout">
                <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
    </div>
</nav>

<div class="hero-header text-center">
    <div class="container">
        <h1 class="display-5 fw-bold mb-2">Explore the Great Outdoors</h1>
        <p class="lead opacity-75">Sewa peralatan camping kualitas terbaik hanya di OutdoorKit.</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row g-4">
        <?php while($row = mysqli_fetch_assoc($data)): ?>
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="card card-alat h-100 p-2">
                <div class="card-icon">
                    <i class="bi bi-tent"></i> </div>

                <div class="card-body pt-2 px-3">
                    <h5 class="fw-bold mb-1 text-truncate"><?= htmlspecialchars($row['nama_alat']); ?></h5>
                    <p class="text-muted small mb-3"><i class="bi bi-geo-alt-fill me-1"></i> Ready di Gudang</p>
                    
                    <div class="d-flex justify-content-between align-items-end mb-3">
                        <div>
                            <span class="price-tag">Rp <?= number_format($row['harga_per_hari'], 0, ',', '.'); ?></span>
                            <small class="text-muted">/hari</small>
                        </div>
                        <span class="stok-label <?= $row['stok'] > 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger'; ?>">
                            <?= $row['stok'] > 0 ? 'Stok: ' . $row['stok'] : 'Habis'; ?>
                        </span>
                    </div>

                    <?php if($row['stok'] > 0): ?>
                        <a href="form_pinjam.php?id=<?= $row['id_alat']; ?>" class="btn btn-rent w-100">
                            <i class="bi bi-plus-lg me-2"></i> Sewa Sekarang
                        </a>
                    <?php else: ?>
                        <button class="btn btn-secondary w-100 py-2" disabled style="border-radius:15px;">
                            <i class="bi bi-slash-circle me-2"></i> Tidak Tersedia
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<footer class="text-center py-5">
    <p class="text-muted small">&copy; 2024 <b>OutdoorKit</b> - Peralatan Camping & Adventure</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>