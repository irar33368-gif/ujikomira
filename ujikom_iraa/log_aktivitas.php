<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['username']) || $_SESSION['level'] != 'admin'){ header("location:login.php"); exit(); }
$data = mysqli_query($koneksi, "SELECT * FROM log_aktivitas ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Log Aktivitas - OutdoorKit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { background: #f4f7f6; font-family: 'Poppins', sans-serif; display: flex; }
        .main { flex: 1; margin-left: 260px; padding: 40px; width: calc(100% - 260px); }
        .card-custom { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .badge-log { padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 500; display: inline-block; }
        .bg-tambah { background: #e3f2fd; color: #1565c0; border: 1px solid #bbdefb; }
        .bg-hapus { background: #ffebee; color: #c62828; border: 1px solid #ffcdd2; }
        .bg-default { background: #f1f8e9; color: #2e7d32; border: 1px solid #dcedc8; }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main">
        <h2 class="fw-bold mb-4" style="color: #1b5e20;">Log Aktivitas Sistem</h2>
        <div class="card-custom">
            <table class="table table-hover">
                <thead class="table-dark"><tr><th>NO</th><th>AKTIVITAS</th><th>WAKTU</th></tr></thead>
                <tbody>
                    <?php $no=1; while($d=mysqli_fetch_array($data)){ 
                        $act = strtolower($d['aktivitas']);
                        $class = (strpos($act, 'hapus') !== false) ? 'bg-hapus' : ((strpos($act, 'tambah') !== false) ? 'bg-tambah' : 'bg-default');
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><span class="badge-log <?= $class ?>"><?= $d['aktivitas'] ?></span></td>
                        <td class="text-muted small"><?= date('d/m/Y H:i', strtotime($d['tanggal'])) ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>