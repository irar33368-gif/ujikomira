<?php
session_start();
if(!isset($_SESSION['status'])){
    header("Location: login.php");
    exit;
}

$alat = $_GET['alat'] ?? '';

// Array data alat
$harga = [
    'tenda_dome' => 'Rp 50.000 / hari',
    'sleeping_bag' => 'Rp 20.000 / hari',
    'kompor_portable' => 'Rp 25.000 / hari',
    'matras' => 'Rp 45.000 / hari',
    'hammock' => 'Rp 50.000 / hari'
];

$nama_alat_arr = [
    'tenda_dome' => 'Tenda Dome',
    'sleeping_bag' => 'Sleeping Bag',
    'kompor_portable' => 'Kompor Portable',
    'matras' => 'Matras',
    'hammock' => 'Hammock'
];

$nama_alat = $nama_alat_arr[$alat] ?? 'Alat tersedia';
$harga_alat = $harga[$alat] ?? ' 50.000 ';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sewa <?php echo htmlspecialchars($nama_alat); ?></title>
<style>
* {margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#f4f6f5;color:#2c3e50;padding:20px;}
.container{max-width:600px;margin:50px auto;background:#fff;padding:30px;border-radius:12px;box-shadow:0 5px 15px rgba(0,0,0,0.1);}
h1{text-align:center;color:#2e7d32;margin-bottom:20px;}
p{text-align:center;font-size:1.2rem;margin-bottom:30px;}
form{display:flex;flex-direction:column;gap:15px;}
label{font-weight:600;margin-bottom:5px;}
input[type="number"]{padding:10px;border-radius:6px;border:1px solid #c8e6c9;width:100%;}
input[type="submit"]{padding:12px;background:#2e7d32;color:white;font-weight:600;border:none;border-radius:8px;cursor:pointer;transition:0.3s;}
input[type="submit"]:hover{background:#1b4d1b;}
p a{display:block;text-align:center;margin-top:20px;color:#2e7d32;text-decoration:none;font-weight:500;}
p a:hover{text-decoration:underline;}
@media(max-width:500px){.container{margin:20px;padding:20px;}}
</style>
</head>
<body>

<div class="container">
    <h1>Sewa Alat: <?php echo htmlspecialchars($nama_alat); ?></h1>
    <p>Harga: <?php echo $harga_alat; ?></p>

    <form action="proses_sewa.php" method="post">
        <input type="hidden" name="alat" value="<?php echo htmlspecialchars($alat); ?>">
        
        <label>Jumlah:</label>
        <input type="number" name="jumlah" min="1" value="1" required>

        <label>Lama Sewa (hari):</label>
        <input type="number" name="lama" min="1" value="1" required>

        <input type="submit" value="Sewa Sekarang">
    </form>

    <p><a href="peminjam.php">Kembali ke Home</a></p>
</div>

</body>
</html>
