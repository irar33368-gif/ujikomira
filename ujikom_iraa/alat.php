<?php
session_start();
// Pastikan file koneksi.php ada di folder yang sama
include 'koneksi.php'; 

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("location:login.php"); 
    exit();
}

// PROSES TAMBAH DATA
if (isset($_POST['tambah_alat'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_alat']);
    $kat = $_POST['id_kategori'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];
    $kondisi = $_POST['kondisi'];

    $query_tambah = "INSERT INTO alat (id_kategori, nama_alat, stok, harga_per_hari, kondisi, status) 
                     VALUES ('$kat', '$nama', '$stok', '$harga', '$kondisi', 'Tersedia')";
    
    if(mysqli_query($koneksi, $query_tambah)) {
        header("location:alat.php?pesan=sukses");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}

// AMBIL DATA UNTUK TABEL
$data_alat = mysqli_query($koneksi, "SELECT alat.*, kategori.nama_kategori 
                                    FROM alat 
                                    LEFT JOIN kategori ON alat.id_kategori = kategori.id_kategori");
$data_kategori = mysqli_query($koneksi, "SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Alat - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body { display: flex; background: #f4f7f6; min-height: 100vh; margin: 0; }
        .sidebar { width: 260px; background: #1b5e20; color: white; padding: 25px; position: fixed; height: 100vh; z-index: 100; }
        .nav-link { color: rgba(255,255,255,0.8); margin-bottom: 10px; text-decoration: none; display: block; padding: 10px; border-radius: 8px; font-size: 14px; }
        .nav-link:hover { background: rgba(255,255,255,0.1); color: white; }
        .content { margin-left: 260px; width: 100%; padding: 40px; }
        .card-custom { border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); background: white; }
    </style>
</head>
<body>

<?php 
if(file_exists('sidebar.php')) {
    include 'sidebar.php'; 
} else {
    echo "<div style='color:red; padding:20px;'>File sidebar.php tidak ditemukan!</div>";
}
?>

<div class="content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-success">Manajemen Alat</h2>
        <button class="btn btn-success px-4 rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg me-2"></i> Tambah Alat
        </button>
    </div>

    <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'sukses'): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4" role="alert">
            Data berhasil disimpan!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card card-custom p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr class="text-muted" style="font-size: 13px;">
                        <th>NAMA ALAT</th>
                        <th>KATEGORI</th>
                        <th>STOK</th>
                        <th>HARGA/HARI</th>
                        <th>KONDISI</th>
                        <th class="text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($data_alat)): ?>
                    <tr>
                        <td class="fw-bold"><?= $row['nama_alat']; ?></td>
                        <td><span class="badge bg-light text-dark border"><?= $row['nama_kategori'] ?? 'Tanpa Kategori'; ?></span></td>
                        <td><?= $row['stok']; ?> Unit</td>
                        <td class="text-success fw-bold">Rp <?= number_format($row['harga_per_hari'], 0, ',', '.'); ?></td>
                        <td>
                            <span class="badge <?= $row['kondisi']=='Baik'?'bg-success-subtle text-success':'bg-danger-subtle text-danger' ?>">
                                <?= $row['kondisi']; ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="hapus_alat.php?id=<?= $row['id_alat']; ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Hapus alat ini?')">
                                <i class="bi bi-trash3"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 p-3" style="border-radius: 20px;">
            <form method="POST">
                <div class="modal-body">
                    <h5 class="fw-bold mb-4">Input Data Alat</h5>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Alat</label>
                        <input type="text" name="nama_alat" class="form-control rounded-3" placeholder="Contoh: Tenda Dome" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kategori</label>
                        <select name="id_kategori" class="form-select rounded-3" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php while($k = mysqli_fetch_assoc($data_kategori)): ?>
                                <option value="<?= $k['id_kategori']; ?>"><?= $k['nama_kategori']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Stok</label>
                            <input type="number" name="stok" class="form-control rounded-3" placeholder="0" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Harga/Hari</label>
                            <input type="number" name="harga" class="form-control rounded-3" placeholder="Rp" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold">Kondisi</label>
                        <select name="kondisi" class="form-select rounded-3">
                            <option value="Baik">Kondisi: Baik</option>
                            <option value="Rusak">Kondisi: Rusak</option>
                        </select>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" name="tambah_alat" class="btn btn-success py-2 rounded-3 fw-bold">Simpan Data</button>
                        <button type="button" class="btn btn-light py-2 rounded-3 fw-bold" data-bs-dismiss="modal">Batal</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>