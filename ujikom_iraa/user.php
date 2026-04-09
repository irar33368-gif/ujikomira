<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['level'] != 'admin') {
    header("Location: login.php");
    exit;
}

// ... (Logika Tambah & Hapus User tetap sama seperti sebelumnya) ...
if (isset($_POST['tambah_user'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $password = md5($_POST['password']); 
    $level    = $_POST['level'];
    $query_tambah = "INSERT INTO user (username, password, nama, level) VALUES ('$username', '$password', '$nama', '$level')";
    mysqli_query($koneksi, $query_tambah);
    header("Location: user.php");
}

if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM user WHERE id='$id'");
    header("Location: user.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - OutdoorKit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        body { 
            background-color: #f1f8e9; 
            font-family: 'Poppins', sans-serif; 
        }

        /* Ini kunci utamanya: Mendorong konten agar tidak tertutup sidebar */
        .wrapper {
            display: flex;
        }

        .main-content {
            flex: 1;
            margin-left: 260px; /* Lebar sidebar kamu */
            padding: 40px;
            width: calc(100% - 260px);
        }

        .card-custom {
            background: white;
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            padding: 20px;
        }

        .table thead { background-color: #2e7d32; color: white; }

        @media (max-width: 992px) {
            .main-content { margin-left: 0; width: 100%; }
        }
    </style>
</head>
<body>

    <div class="wrapper">
        <?php include 'sidebar.php'; ?>

        <div class="main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold" style="color: #143616;">Manajemen User</h2>
                <button class="btn btn-success px-4" data-bs-toggle="modal" data-bs-target="#modalTambah" style="background-color: #2e7d32; border: none;">
                    <i class="bi bi-person-plus-fill me-2"></i> Tambah User
                </button>
            </div>

            <div class="card-custom">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>USERNAME</th>
                                <th>KONTAK</th>
                                <th>LEVEL</th>
                                <th class="text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $query = mysqli_query($koneksi, "SELECT * FROM user ORDER BY id DESC");
                            while ($row = mysqli_fetch_assoc($query)) {
                            ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td class="fw-bold"><?= $row['username']; ?></td>
                                <td><?= $row['nama']; ?></td>
                                <td><span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25"><?= ucfirst($row['level']); ?></span></td>
                                <td class="text-center">
                                    <a href="user.php?hapus=<?= $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus user?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 15px;">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama/Kontak</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Level</label>
                            <select name="level" class="form-select">
                                <option value="admin">Admin</option>
                                <option value="petugas">Petugas</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="submit" name="tambah_user" class="btn btn-success w-100">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>