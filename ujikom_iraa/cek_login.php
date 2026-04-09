<?php
session_start();
include 'koneksi.php';

if(isset($_POST['username'], $_POST['password'])){
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username'");
    if(mysqli_num_rows($query) > 0){
        $row = mysqli_fetch_assoc($query);
        if($password === $row['password']){ 
            $_SESSION['username'] = $row['username'];
            $_SESSION['level'] = $row['level'];
            $_SESSION['status'] = "login";

            $level = strtolower($row['level']);
            if($level=="admin") header("Location: dashboard.php");
            elseif($level=="petugas") header("Location: halaman_petugas.php");
            elseif($level=="peminjam") header("Location: halaman_peminjam.php");
            exit;
        } else {
            header("Location: login.php?pesan=gagal");
        }
    } else {
        header("Location: login.php?pesan=gagal");
    }
} else {
    header("Location: login.php");
}
?>