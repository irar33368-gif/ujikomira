<?php
session_start();
include 'koneksi.php';

// 1. Proteksi Halaman
if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("location:login.php");
    exit();
}

// 2. Logika Tambah Kategori
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kategori = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);
    mysqli_query($koneksi, "INSERT INTO kategori (nama_kategori) VALUES ('$kategori')");
    header("Location: kategori.php");
    exit();
}

$data = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Alat - OutdoorKit</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #1b5e20;
            --primary-light: #2e7d32;
            --bg-body: #f4f7f6;
        }

        body {
            background-color: var(--bg-body);
            font-family: 'Poppins', sans-serif;
            margin: 0;
            display: flex;
        }

        /* --- PENYEIMBANG SIDEBAR --- */
        .main-content { 
            flex: 1; 
            margin-left: 260px; /* Sesuai lebar sidebar dashboard */
            padding: 40px; 
            width: calc(100% - 260px);
        }

        .header-title {
            color: var(--primary);
            border-bottom: 3px solid #ffc107;
            display: inline-block;
            padding-bottom: 5px;
            margin-bottom: 25px;
        }

        /* --- CARD & TABLE --- */
        .card-custom {
            background: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.03);
            border: none;
        }

        .table thead { 
            background: linear-gradient(135deg, var(--primary-light), var(--primary)); 
            color: white; 
        }
        
        .table thead th { 
            padding: 15px; 
            font-weight: 500; 
            border: none; 
        }

        /* --- FORM STYLING --- */
        .input-group-custom {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
            border: 1px solid #e9ecef;
        }

        .btn-save {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 10px;
            transition: 0.3s;
        }

        .btn-save:hover {
            background-color: var(--primary-light);
            transform: translateY(-2px);
            color: white;
        }

        @media (max-width: 992px) {
            .main-content { margin-left: 0; width: 100%; padding: 20px; }
        }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold header-title">Kategori Alat</h2>
                <p class="text-muted small">Kelola pengelompokan perlengkapan outdoor.</p>
            </div>
        </div>

        <div class="card-custom mb-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-plus-circle me-2 text-success"></i>Tambah Kategori Baru</h6>
            <form method="POST" class="row g-3">
                <div class="col-md-8">
                    <input type="text" name="nama_kategori" class="form-control form-control-lg bg-light border-0 shadow-sm" 
                           placeholder="Contoh: Tenda, Carrier, Cooking Set..." required style="font-size: 14px;">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-save w-100 h-100 shadow-sm">
                        <i class="bi bi-check-lg me-2"></i>Simpan Kategori
                    </button>
                </div>
            </form>
        </div>

        <div class="card-custom">
            <div class="search mb-4">
                <div class="input-group shadow-sm" style="border-radius: 10px; overflow: hidden;">
                    <span class="input-group-text border-0 bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" id="search" class="form-control border-0 py-2" placeholder="Cari nama kategori..." onkeyup="filterKategori()">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle" id="tableKategori">
                    <thead>
                        <tr>
                            <th width="80">NO</th>
                            <th>NAMA KATEGORI</th>
                            <th width="150" class="text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; while($d=mysqli_fetch_array($data)){ ?>
                        <tr>
                            <td class="ps-3 text-muted"><?= $no++ ?></td>
                            <td class="fw-bold text-dark"><?= $d['nama_kategori'] ?></td>
                            <td class="text-center">
                                <a class="btn btn-sm btn-outline-danger px-3" 
                                   href="hapus_kategori.php?id=<?= $d['id_kategori'] ?>"
                                   onclick="return confirm('Hapus kategori ini?')"
                                   style="border-radius: 8px;">
                                    <i class="bi bi-trash me-1"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
    function filterKategori(){
        let input = document.getElementById("search").value.toLowerCase();
        let rows = document.querySelectorAll("#tableKategori tbody tr");

        rows.forEach((row) => {
            row.style.display = row.innerText.toLowerCase().includes(input) ? "" : "none";
        });
    }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>