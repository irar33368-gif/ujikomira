<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: login.php");
    exit;
}

if (isset($_POST['tambah'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $level    = $_POST['level'];

    mysqli_query($koneksi, "INSERT INTO user (username, nama, password, level) VALUES('$username','','$password','$level')");
    header("Location: kelola_user.php");
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM user WHERE id='$id'");
    header("Location: kelola_user.php");
}
if (isset($_POST['edit'])) {
    $id       = $_POST['id'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $level    = $_POST['level'];

    mysqli_query($koneksi, "UPDATE user SET username='$username', password='$password', level='$level' WHERE id='$id'");
    header("Location: kelola_user.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola User</title>
    <style>
        body{font-family:Arial;background:#f2f2f2}
        .container{width:90%;margin:auto}
        h2{text-align:center}
        table{width:100%;border-collapse:collapse;background:#fff}
        th,td{padding:10px;border:1px solid #ccc;text-align:center}
        th{background:#3498db;color:#fff}
        form{background:#fff;padding:15px;margin-bottom:20px}
        input,select,button{padding:8px;margin:5px}
        button{background:#3498db;color:#fff;border:none;cursor:pointer}
        a{color:red;text-decoration:none}
    </style>
</head>
<body>

<div class="container">
<h2>Kelola User</h2>

<form method="post">
    <h3>Tambah User</h3>
    <input type="text" name="username" placeholder="Username" required>
    <input type="text" name="password" placeholder="Password" required>
    <select name="level" required>
        <option value="">Pilih Level</option>
        <option value="admin">Admin</option>
        <option value="petugas">Petugas</option>
        <option value="peminjam">Peminjam</option>
    </select>
    <button type="submit" name="tambah">Tambah</button>
</form>

<table>
<tr>
    <th>No</th>
    <th>Username</th>
    <th>Password</th>
    <th>Level</th>
    <th>Aksi</th>
</tr>

<?php
$no=1;
$data = mysqli_query($koneksi,"SELECT * FROM user");
while($u = mysqli_fetch_assoc($data)){
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $u['username'] ?></td>
    <td><?= $u['password'] ?></td>
    <td><?= $u['level'] ?></td>
    <td>
        <form method="post" style="display:inline-block">
            <input type="hidden" name="id" value="<?= $u['id'] ?>">
            <input type="text" name="username" value="<?= $u['username'] ?>" required>
            <input type="text" name="password" value="<?= $u['password'] ?>" required>
            <select name="level">
                <option value="admin" <?= $u['level']=='admin'?'selected':'' ?>>Admin</option>
                <option value="petugas" <?= $u['level']=='petugas'?'selected':'' ?>>Petugas</option>
                <option value="peminjam" <?= $u['level']=='peminjam'?'selected':'' ?>>Peminjam</option>
            </select>
            <button type="submit" name="edit">Ubah</button>
        </form>

        <a href="?hapus=<?= $u['id'] ?>" onclick="return confirm('Hapus user?')">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>

<br>
<a href="halaman_admin.php">⬅ Kembali ke Dashboard</a>
</div>

</body>
</html>
