<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['level'] != 'admin'){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: url('upload/camping.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #333;
            line-height: 1.6;
            min-height: 100vh;
            position: relative;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.4);
            z-index: -1;
        }
        .navbar {
            background: linear-gradient(135deg, #2d5016 0%, #4a7c2a 100%);
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            position: relative;
            z-index: 1;
        }

        .brand {
            color: #fff;
            font-size: 1.5rem;
            font-weight: 600;
            text-decoration: none;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
        }

        .btn-logout {
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.3s;
        }

        .btn-logout:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            position: relative;
            z-index: 1;
        }

        h2 {
            color: #fff;
            text-align: center;
            margin-bottom: 30px;
            font-size: 2rem;
            font-weight: 600;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            backdrop-filter: blur(10px);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.25);
        }

        ul {
            list-style: none;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        li {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 10px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        li:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        }

        li a {
            display: block;
            padding: 20px;
            text-decoration: none;
            color: #2d5016;
            font-weight: 500;
            font-size: 1rem;
            text-align: center;
            transition: color 0.3s;
        }

        li a:hover {
            color: #1e3a0f;
            background: rgba(45, 80, 22, 0.1);
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 10px;
            }
            
            .brand {
                font-size: 1.2rem;
            }
            
            .container {
                margin: 30px auto;
                padding: 15px;
            }
            
            h2 {
                font-size: 1.5rem;
            }
            
            .card {
                padding: 20px;
            }
            
            ul {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            li a {
                padding: 15px;
                font-size: 0.95rem;
            }
        }
    </style>
</head>
<body>

<div class="navbar">
    <a href="#" class="brand">Outdoorkit - Admin</a>
    <a href="logout.php" class="btn-logout"><i class="fa fa-sign-out-alt"></i> Logout</a>
</div>

<div class="container">
    <h2>Dashboard Admin</h2>
    <div class="card">
        <ul>
            <li><a href="kelola_user.php">Kelola User</a></li>
            <li><a href="kelola_alat.php">Kelola Alat</a></li>
            <li><a href="kelola_kategori.php">Kelola Kategori</a></li>
            <li><a href="kelola_peminjaman.php">Kelola Data Peminjaman</a></li>
            <li><a href="kelola_pengembalian.php">Kelola Pengembalian</a></li>
            <li><a href="log_aktivitas.php">Log Aktivitas</a></li>
        </ul>
    </div>
</div>

</body>
</html>