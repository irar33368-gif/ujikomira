<style>
    .sidebar { 
        width: 260px; background: linear-gradient(180deg, #2e7d32, #1b5e20); 
        color: #ffffff; padding: 30px 20px; position: fixed; 
        height: 100vh; left: 0; top: 0; z-index: 1000;
        box-shadow: 4px 0 10px rgba(0,0,0,0.1);
    }
    .sidebar h2 { text-align: center; margin-bottom: 40px; font-weight: 600; font-size: 22px; color: white; }
    .sidebar a { 
        display: flex; align-items: center; color: rgba(255,255,255,0.8); 
        text-decoration: none; padding: 12px 15px; border-radius: 10px; 
        margin-bottom: 8px; transition: 0.3s; font-size: 14px;
    }
    .sidebar a i { margin-right: 12px; font-size: 18px; width: 25px; }
    .sidebar a:hover { background: rgba(255,255,255,0.15); color: #ffc107; transform: translateX(5px); }
    .menu-label { font-size: 10px; color: rgba(255,255,255,0.4); font-weight: bold; margin: 20px 0 10px 15px; display: block; text-transform: uppercase; }
</style>

<div class="sidebar">
    <h2>OUTDOOR<span style="color: #ffc107;">KIT</span></h2>
    <span class="menu-label">Master Data</span>
    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="user.php"><i class="bi bi-people"></i> Manajemen User</a>
    <a href="kategori.php"><i class="bi bi-tags"></i> Kategori Alat</a>
    <a href="alat.php"><i class="bi bi-backpack"></i> Data Alat</a>
    <span class="menu-label">Transaksi</span>
    <a href="peminjaman.php"><i class="bi bi-cart-check"></i> Peminjaman</a>
    <a href="pengembalian.php"><i class="bi bi-arrow-repeat"></i> Pengembalian</a>
    <a href="log_aktivitas.php"><i class="bi bi-clock-history"></i> Log Aktivitas</a>
    <hr style="border-color: rgba(255,255,255,0.1);">
    <a href="logout.php" style="color: #ff8a80;"><i class="bi bi-box-arrow-left"></i> Logout</a>
</div>