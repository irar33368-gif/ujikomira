<?php
session_start();
include 'koneksi.php';

if(isset($_POST['simpan'])){
    $username = $_POST['username'];
    $password = md5($_POST['password']); // Menggunakan MD5 sesuai standar lama, disarankan password_hash
    $nama     = $_POST['nama'];
    $level    = $_POST['level'];

    $query = mysqli_query($koneksi, "INSERT INTO user (username, password, nama, level) VALUES ('$username', '$password', '$nama', '$level')");

    if($query){
        echo "<script>alert('User Berhasil Ditambahkan'); window.location='user.php';</script>";
    } else {
        echo "<script>alert('Gagal Menambah User');</script>";
    }
}
?>

<div class="main" style="margin-left: 260px; padding: 40px;">
    <div class="card-table mx-auto" style="max-width: 600px;">
        <h3>Tambah User</h3>
        <form method="POST">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Level</label>
                <select name="level" class="form-control">
                    <option value="admin">Admin</option>
                    <option value="user">User</option>
                </select>
            </div>
            <button type="submit" name="simpan" class="btn btn-primary">Simpan User</button>
            <a href="user.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>