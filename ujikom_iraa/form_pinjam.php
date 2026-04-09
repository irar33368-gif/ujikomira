<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['username']) || $_SESSION['level'] != 'peminjam'){
    header("Location: login.php"); exit;
}

$id_alat = isset($_GET['id']) ? intval($_GET['id']) : 0;
$query_alat = mysqli_query($koneksi, "SELECT * FROM alat WHERE id_alat='$id_alat'");
$alat = mysqli_fetch_assoc($query_alat);

if(!$alat) {
    echo "<script>alert('Alat tidak ditemukan!'); window.location='daftar_alat.php';</script>";
    exit;
}

$username_session = $_SESSION['username'];
$user = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username_session'"));

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $jumlah = intval($_POST['jumlah']);
    $lama = intval($_POST['lama']);
    $tgl_p = $_POST['tanggal_pinjam'];
    $total_harga = intval($_POST['total_harga_input']);
    $metode_bayar = $_POST['metode_pembayaran']; // Ambil metode pembayaran
    
    if(strtotime($tgl_p) < strtotime(date('Y-m-d'))) {
        echo "<script>alert('Tanggal tidak valid!'); window.location='form_pinjam.php?id=$id_alat';</script>";
        exit;
    }

    $tgl_k = date('Y-m-d', strtotime("+$lama days", strtotime($tgl_p)));
    $harga_per_hari = $alat['harga_per_hari'];

    if($jumlah > $alat['stok']){
        echo "<script>alert('Maaf, stok tidak mencukupi!');</script>";
    } else if ($lama < 1) {
        echo "<script>alert('Nominal uang tidak cukup untuk sewa minimal 1 hari!');</script>";
    } else {
        // QUERY INSERT SEKARANG TERMASUK metode_pembayaran
        $sql = "INSERT INTO peminjaman (id_user, alat_id, username, alat, tanggal_pinjam, tanggal_kembali, lama_sewa, jumlah, harga_per_hari, total_harga, metode_pembayaran, status, created_at) 
                VALUES ('{$user['id_user']}', '$id_alat', '{$user['username']}', '{$alat['nama_alat']}', '$tgl_p', '$tgl_k', '$lama', '$jumlah', '$harga_per_hari', '$total_harga', '$metode_bayar', 'pending', NOW())";
        
        if(mysqli_query($koneksi, $sql)){
            echo "<script>alert('Peminjaman berhasil diajukan! Silahkan lakukan pembayaran melalui $metode_bayar dan tunggu persetujuan petugas.'); window.location='halaman_peminjam.php';</script>";
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sewa <?= $alat['nama_alat']; ?> - OutdoorKit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f1f5f9; color: #1e293b; }
        .card-booking { border: none; border-radius: 30px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .bg-forest { background: linear-gradient(135deg, #064e3b 0%, #065f46 100%); color: white; }
        .form-label { font-weight: 700; font-size: 0.75rem; color: #64748b; letter-spacing: 0.8px; text-transform: uppercase; }
        .form-control, .form-select { border-radius: 12px; padding: 12px 15px; border: 1px solid #e2e8f0; font-weight: 600; }
        .total-box { background: #f0fdf4; border: 2px dashed #16a34a; border-radius: 20px; padding: 20px; }
        .btn-submit { background: #064e3b; color: white; border: none; padding: 16px; border-radius: 15px; font-weight: 800; transition: 0.3s; width: 100%; }
        .btn-submit:hover { background: #032f24; transform: translateY(-3px); }
    </style>
</head>
<body class="py-5">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card card-booking">
                <div class="row g-0">
                    <div class="col-md-5 bg-forest p-5 text-center">
                        <i class="bi bi-wallet2 mb-4" style="font-size: 4rem; color: #fbbf24;"></i>
                        <h2 class="fw-bold"><?= $alat['nama_alat']; ?></h2>
                        <p class="opacity-75">Sewa berkualitas, petualangan tanpa batas.</p>
                        <hr class="my-4 opacity-25">
                        <div class="p-3 bg-white bg-opacity-10 rounded-4">
                            <small class="d-block opacity-75">Harga Unit</small>
                            <span class="fs-4 fw-bold">Rp <?= number_format($alat['harga_per_hari'], 0, ',', '.'); ?></span>
                        </div>
                    </div>

                    <div class="col-md-7 bg-white p-5">
                        <h4 class="fw-800 mb-4 text-dark">Lengkapi Form Sewa</h4>
                        
                        <form method="POST">
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label class="form-label">Unit</label>
                                    <input type="number" name="jumlah" id="jumlah" class="form-control" min="1" max="<?= $alat['stok']; ?>" value="1" oninput="calculate()">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Tanggal Ambil</label>
                                    <input type="date" name="tanggal_pinjam" class="form-control" min="<?= date('Y-m-d'); ?>" value="<?= date('Y-m-d'); ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Budget Sewa (Uang Anda)</label>
                                <input type="number" name="total_harga_input" id="total_harga" class="form-control" placeholder="Contoh: 30000" oninput="calculate()" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Durasi (Otomatis)</label>
                                <input type="text" name="lama" id="lama" class="form-control bg-light" readonly value="0">
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Metode Pembayaran</label>
                                <select name="metode_pembayaran" class="form-select" required>
                                    <option value="">-- Pilih Pembayaran --</option>
                                    <option value="Tunai / Cash">Tunai / Cash (Bayar di Toko)</option>
                                    <option value="Transfer Bank">Transfer Bank (BCA/Mandiri)</option>
                                    <option value="E-Wallet">E-Wallet (DANA/OVO/GoPay)</option>
                                </select>
                            </div>

                            <div class="total-box mb-4 text-center">
                                <small class="text-muted fw-bold">TOTAL BAYAR</small>
                                <h2 class="fw-900 text-success m-0" id="totalDisplay">Rp 0</h2>
                            </div>

                            <button type="submit" class="btn btn-submit">
                                <i class="bi bi-cart-check-fill me-2"></i> AJUKAN PEMINJAMAN
                            </button>
                            <div class="text-center mt-3">
                                <a href="daftar_alat.php" class="text-muted small text-decoration-none">Batal dan Kembali</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const pricePerDay = <?= intval($alat['harga_per_hari']); ?>;
    function calculate() {
        const budget = parseInt(document.getElementById('total_harga').value) || 0;
        const qty = parseInt(document.getElementById('jumlah').value) || 1;
        
        // Hitung hari
        const days = Math.floor(budget / (pricePerDay * qty));
        document.getElementById('lama').value = days + " Hari";
        
        // Format Rupiah
        document.getElementById('totalDisplay').innerText = "Rp " + budget.toLocaleString('id-ID');
    }
</script>
</body>
</html>