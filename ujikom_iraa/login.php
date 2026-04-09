<?php
session_start();


if (isset($_SESSION['status']) && $_SESSION['status'] == "login") {

    $level = strtolower(trim($_SESSION['level']));

    if($level == 'admin'){
        header("Location: dashboard.php");
    }
    elseif($level == 'petugas'){
        header("Location: halaman_petugas.php");
    }
    elseif($level == 'peminjam'){
        header("Location: halaman_peminjam.php");
    }

    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN Outdoorkit</title>
    <link rel="stylesheet" href="style.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        *{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}

        body {
            min-height: 100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background: linear-gradient(135deg,#1e3a16,#4a7c2a);
            padding:20px;
            color:#fff;
        }

        body::before{
            content:'';
            position:absolute;
            inset:0;
            background: rgba(0,0,0,0.3);
            z-index:0;
        }

        .kotak_login{
            position:relative;
            width:100%;
            max-width:400px;
            padding:50px 40px;
            background: rgba(255,255,255,0.05);
            border-radius:20px;
            backdrop-filter: blur(12px);
            border:1px solid rgba(255,255,255,0.15);
            box-shadow:0 15px 40px rgba(0,0,0,0.4);
            z-index:1;
        }

        h1{text-align:center;font-size:2.5rem;margin-bottom:30px;color:#c5f4c5;}

        label{display:block;margin-bottom:8px;font-weight:500;color:#d0f0d0;}

        .form_login{
            width:100%;
            padding:14px 18px;
            margin-bottom:20px;
            border-radius:12px;
            border:1px solid rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.08);
            color:#fff;
            font-size:1rem;
        }

        .form_login:focus{
            border-color:#a4e89f;
            background: rgba(255,255,255,0.12);
            outline:none;
            box-shadow:0 0 12px rgba(164,232,159,0.5);
        }

        .tombol_login{
            width:100%;
            padding:16px;
            font-size:1.1rem;
            font-weight:600;
            border:none;
            border-radius:50px;
            cursor:pointer;
            background: linear-gradient(135deg,#4a7c2a,#6fcf5f);
            color:#fff;
            transition: all 0.3s ease;
        }

        .tombol_login:hover{
            background: linear-gradient(135deg,#6fcf5f,#4a7c2a);
            transform: translateY(-3px);
            box-shadow:0 8px 25px rgba(76,188,64,0.4);
        }

        .alert{
            background: linear-gradient(135deg,#ff6b6b,#f7c59f);
            color:#fff;
            padding:14px;
            text-align:center;
            border-radius:12px;
            margin-bottom:25px;
            font-weight:500;
            box-shadow:0 6px 15px rgba(0,0,0,0.3);
        }

        .link{
            display:block;
            text-align:center;
            margin-top:12px;
            color:#a4e89f;
            font-weight:500;
            text-decoration:none;
        }

        .link:hover{color:#fff;}
    </style>
</head>
<body>

<div class="kotak_login">
    <h1>LOGIN</h1>

    <?php
    if (isset($_GET['pesan']) && $_GET['pesan'] == "gagal") {
        echo "<div class='alert'>Username dan Password tidak sesuai!</div>";
    }
    ?>

    <form action="cek_login.php" method="post">
        <label>Username</label>
        <input type="text" name="username" class="form_login" placeholder="Username .." required>

        <label>Password</label>
        <input type="password" name="password" class="form_login" placeholder="Password .." required>

        <input type="submit" class="tombol_login" value="LOGIN">
    </form>

    <a class="link" href="register.php">daftar</a>
</div>

</body>
</html>
