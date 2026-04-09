<?php
session_start();
include 'koneksi.php';

// 1. Proteksi Halaman (Cek Login & Level)
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['level'] != 'admin') {
    header("Location: login.php");
    exit;
}

// 2. Ambil Data Statistik (Optimasi Query)
// Total User
$resUser = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM user");
$total_user = mysqli_fetch_assoc($resUser)['total'] ?? 0;

// Total Jenis Alat
$resAlat = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM alat");
$total_alat = mysqli_fetch_assoc($resAlat)['total'] ?? 0;

// Total Barang Dipinjam (Menggunakan status dari tabel peminjaman)
$resDipinjam = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM peminjaman WHERE LOWER(status)='dipinjam'");
$total_dipinjam = mysqli_fetch_assoc($resDipinjam)['total'] ?? 0;

// Total Stok Tersedia (SUM stok dari seluruh alat)
$resStok = mysqli_query($koneksi, "SELECT SUM(stok) AS total FROM alat");
$total_tersedia = mysqli_fetch_assoc($resStok)['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - OutdoorKit</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --primary: #1b5e20;
            --primary-light: #2e7d32;
            --bg-body: #f4f7f6;
            --white: #ffffff;
            --text-main: #333;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--bg-body);
            display: flex;
            min-height: 100vh;
            color: var(--text-main);
        }

        /* --- SIDEBAR --- */
        .sidebar { 
            width: 260px; 
            background: linear-gradient(180deg, var(--primary-light), var(--primary)); 
            color: var(--white); 
            padding: 30px 20px; 
            position: fixed; 
            height: 100vh; 
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar h2 { 
            text-align: center; 
            margin-bottom: 40px; 
            font-weight: 600; 
            font-size: 22px;
            letter-spacing: 1px;
        }

        .sidebar a { 
            display: flex;
            align-items: center;
            color: rgba(255,255,255,0.8); 
            text-decoration: none; 
            padding: 12px 15px; 
            border-radius: 10px; 
            margin-bottom: 10px; 
            transition: var(--transition);
            font-size: 14px;
        }

        .sidebar a i { margin-right: 12px; font-size: 18px; }

        .sidebar a:hover { 
            background: rgba(255,255,255,0.15); 
            color: var(--white);
            transform: translateX(5px);
        }

        /* --- MAIN CONTENT --- */
        .main { 
            flex: 1; 
            padding: 40px; 
            margin-left: 260px; 
        }

        .topbar { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 40px; 
        }

        .topbar h1 { 
            color: var(--primary); 
            font-weight: 600; 
            font-size: 26px; 
        }
        
        .user-box { 
            background: var(--white); 
            padding: 12px 25px; 
            border-radius: 50px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* --- STATISTIC CARDS --- */
        .cards { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); 
            gap: 25px; 
        }

        .card { 
            padding: 30px; 
            border-radius: 20px; 
            color: var(--white); 
            position: relative; 
            box-shadow: 0 10px 20px rgba(0,0,0,0.08); 
            transition: var(--transition);
            border: none;
        }

        .card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(0,0,0,0.12); }

        .card h3 { 
            font-size: 12px; 
            opacity: 0.85; 
            text-transform: uppercase; 
            letter-spacing: 1.5px; 
            margin-bottom: 5px;
        }

        .card p { font-size: 36px; font-weight: 700; }

        .card i {
            position: absolute;
            right: 20px;
            bottom: 20px;
            font-size: 40px;
            opacity: 0.2;
        }

        .blue { background: linear-gradient(135deg, #42a5f5, #1565c0); }
        .green { background: linear-gradient(135deg, #66bb6a, #2e7d32); }
        .orange { background: linear-gradient(135deg, #ffa726, #ef6c00); }
        .red { background: linear-gradient(135deg, #ef5350, #c62828); }

        /* --- WELCOME BOX --- */
        .welcome-box {
            margin-top: 40px; 
            background: var(--white); 
            padding: 35px; 
            border-radius: 20px; 
            box-shadow: 0 10px 40px rgba(0,0,0,0.03);
            border-left: 5px solid var(--primary);
        }

        .welcome-box h4 { color: var(--primary); margin-bottom: 15px; font-size: 18px; }
        .welcome-box p { color: #666; font-size: 14px; line-height: 1.8; }

    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main">
        <div class="topbar">
            <h1>Dashboard admin</h1>
            <div class="user-box">
                <i class="bi bi-person-circle text-success"></i>
                <span>Halo, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong></span>
            </div>
        </div>

        <div class="cards">
            <div class="card blue">
                <h3>Total User</h3>
                <p><?= $total_user; ?></p>
                <i class="bi bi-people"></i>
            </div>

            <div class="card green">
                <h3>Jenis Alat</h3>
                <p><?= $total_alat; ?></p>
                <i class="bi bi-backpack"></i>
            </div>

            <div class="card orange">
                <h3>Sedang Dipinjam</h3>
                <p><?= $total_dipinjam; ?></p>
                <i class="bi bi-cart-check"></i>
            </div>

            <div class="card red">
                <h3>Stok Tersedia</h3>
                <p><?= $total_tersedia; ?></p>
                <i class="bi bi-box-seam"></i>
            </div>
        </div>
        
        <div class="welcome-box">
            <h4><i class="bi bi-megaphone me-2"></i> Kontrol Panel Admin</h4>
            <p>
                Selamat datang di sistem manajemen <strong>OutdoorKit</strong>. 
                Di sini Anda dapat memantau seluruh ekosistem penyewaan secara real-time. 
                Gunakan menu navigasi di sebelah kiri untuk melakukan manajemen data pengguna, 
                inventaris alat, serta memantau log aktivitas yang terjadi dalam sistem.
            </p>
        </div>
    </div>

</body>
</html>