<?php
session_start();
if (isset($_SESSION['status']) && $_SESSION['status'] == "login") {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Outdoorkit | Sewa Alat Camping</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Poppins', sans-serif;
  color: #333;
  background-color: #f8f9fa;
}

.navbar {
  background: rgba(123, 165, 123, 0.9);
  backdrop-filter: blur(10px);
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.navbar-brand {
  font-weight: 700;
  font-size: 1.5rem;
  color: #fff !important;
}

.nav-link {
  color: #fff !important;
  font-weight: 500;
  transition: 0.3s;
}

.nav-link:hover {
  color: #ffd700 !important;
}

.btn-outline-light {
  border-color: #fff;
  color: #fff;
  transition: 0.3s;
}

.btn-outline-light:hover {
  background-color: #fff;
  color: #228b22;
}

.hero {
  min-height: 100vh;
  background: linear-gradient(
      rgba(0, 0, 0, 0.5),
      rgba(0, 0, 0, 0.5)
    ),
    url('upload/latar.jpg') center / cover no-repeat;
  display: flex;
  align-items: center;
  text-align: center;
  color: #fff;
}

.hero h1 {
  font-size: 4rem;
  font-weight: 800;
  animation: fadeInUp 1s ease;
}

.hero p {
  font-size: 1.3rem;
  margin: 20px 0;
  animation: fadeInUp 1.3s ease;
}

.hero .btn {
  padding: 14px 32px;
  border-radius: 50px;
  font-weight: 600;
  background: linear-gradient(45deg, #228b22, #32cd32);
  border: none;
}

.feature {
  padding: 80px 0;
}

.feature h2 {
  font-size: 2.5rem;
  font-weight: 700;
  color: #228b22;
}

.feature-box {
  background: #fff;
  padding: 40px 30px;
  border-radius: 20px;
  text-align: center;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
  transition: 0.3s;
}

.feature-box:hover {
  transform: translateY(-10px);
  border: 2px solid #228b22;
}

.feature-box h5 {
  font-size: 1.4rem;
  color: #228b22;
  margin-bottom: 12px;
}

.feature-box p {
  color: #666;
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@media (max-width: 768px) {
  .hero h1 {
    font-size: 2.5rem;
  }

  .hero p {
    font-size: 1rem;
  }
}

.product-card {
  border: none;
  border-radius: 16px;
  overflow: hidden;
  background: #fff;
  box-shadow: 0 8px 25px rgba(0,0,0,0.1);
  transition: 0.3s ease;
}

.product-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 15px 35px rgba(0,0,0,0.2);
}

.product-card img {
  height: 220px;
  object-fit: cover;
}

.product-card .card-body {
  text-align: center;
  padding: 20px;
}

.product-card .card-title {
  font-size: 1.2rem;
  font-weight: 600;
  color: #228b22;
}

.product-card .price {
  font-size: 1rem;
  font-weight: 600;
  color: #2e8b57;
  margin-bottom: 12px;
}

.btn-sewa {
  background: linear-gradient(135deg, #228b22, #32cd32);
  color: #fff;
  border-radius: 30px;
  padding: 8px 22px;
  font-size: 14px;
  transition: 0.3s;
}

.btn-sewa:hover {
  background: linear-gradient(135deg, #1e7a1e, #228b22);
  color: #fff;
}
footer {
    background-color: #2e7d32; 
    color: white;
    text-align: center;
    padding: 20px 10px;
    position: relative;
    bottom: 0;
    width: 100%;
    font-family: 'Poppins', sans-serif;
    box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
}
footer p {
    margin: 0;
    font-size: 0.95rem;
    font-weight: 500;
}
footer a {
    color: #fff;
    text-decoration: underline;
}

footer a:hover {
    color: #c8e6c9; 
}

@media (max-width: 500px) {
    footer {
        padding: 15px 5px;
        font-size: 0.85rem;
    }
}


  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">
    <a class="navbar-brand" href="#">Outdoorkit</a>

    <button
      class="navbar-toggler bg-light"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#nav"
    >
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item">
          <a class="nav-link" href="#home">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#alat">Alat</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#tentang">Tentang</a>
        </li>
        <li class="nav-item ms-lg-3">
          <a href="Login.php" class="btn btn-outline-light">Login</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<section id="home" class="hero">
  <div class="container">
    <h1>Petualangan Dimulai dari Sini</h1>
    <p class="lead mt-3">
      Sewa alat camping lengkap, bersih, dan siap pakai
    </p>
    <a href="login.php" class="btn btn-sewa">sewa sekarang</a>
  
    </a>
  </div>
</section>

<section id="tentang" class="feature bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Kenapa Outdoorkit?</h2>
    </div>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="feature-box">
          <h5>Alat Lengkap</h5>
          <p>Tenda, matras, sleeping bag, kompor, dll</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="feature-box">
          <h5>Bersih & Terawat</h5>
          <p>Alat selalu dicek sebelum & sesudah sewa</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="feature-box">
          <h5>Harga Terjangkau</h5>
          <p>Cocok untuk mahasiswa & komunitas</p>
        </div>
      </div>
    </div>
  </div>
</section>


<section id="alat" class="feature">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Daftar Alat Camping</h2>
    </div>

    <div class="row g-4">
      <div class="col-md-4 col-sm-6">
        <div class="card product-card">
          <img src="upload/tendaa.jpg" class="card-img-top" alt="Tenda Dome">
          <div class="card-body">
            <h5 class="card-title">Tenda Dome</h5>
            <p class="price">Rp 30.000 / hari</p>
            <a href="login.php" class="btn btn-sewa">sewa sekarang</a>
          </div>
        </div>
      </div>

      <div class="col-md-4 col-sm-6">
        <div class="card product-card">
          <img src="upload/sleepingbag.jpg" class="card-img-top" alt="Sleeping Bag">
          <div class="card-body">
            <h5 class="card-title">Sleeping Bag</h5>
            <p class="price">Rp 15.000 / hari</p>
             <a href="login.php" class="btn btn-sewa">sewa sekarang</a>
          </div>
        </div>
      </div>
      <div class="col-md-4 col-sm-6">
        <div class="card product-card">
          <img src="upload/kompor.jpg" class="card-img-top" alt="Kompor Portable">
          <div class="card-body">
            <h5 class="card-title">Kompor Portable</h5>
            <p class="price">Rp 12.000 / hari</p>
             <a href="login.php" class="btn btn-sewa">sewa sekarang</a>
          </div>
        </div>
      </div>
      <div class="col-md-4 col-sm-6">
        <div class="card product-card">
          <img src="upload/matras.jpg" class="card-img-top" alt="Matras">
          <div class="card-body">
            <h5 class="card-title">Matras</h5>
            <p class="price">Rp 15.000 / hari</p>
             <a href="login.php" class="btn btn-sewa">sewa sekarang</a>
          </div>
        </div>
      </div>
      <div class="col-md-4 col-sm-6">
        <div class="card product-card">
          <img src="upload/hammock.jpg" class="card-img-top" alt="Hammock">
          <div class="card-body">
            <h5 class="card-title">Hammock</h5>
            <p class="price">Rp 20.000 / hari</p>
            <a href="login.php" class="btn btn-sewa">sewa sekarang</a>
          </div>
        </div>
      </div>
      <div class="col-md-4 col-sm-6">
        <div class="card product-card">
          <img src="upload/ceril.jpg" class="card-img-top" alt="Hammock">
          <div class="card-body">
            <h5 class="card-title">keril</h5>
            <p class="price">Rp 15.000 / hari</p>
            <a href="login.php" class="btn btn-sewa">sewa sekarang</a>
          </div>
        </div>
      </div>
      <div class="col-md-4 col-sm-6">
        <div class="card product-card">
          <img src="upload/treking.jpg" class="card-img-top" alt="Hammock">
          <div class="card-body">
            <h5 class="card-title">treking</h5>
            <p class="price">Rp 25.000 / hari</p>
            <a href="login.php" class="btn btn-sewa">sewa sekarang</a>
          </div>
        </div>
      </div>
      <div class="col-md-4 col-sm-6">
        <div class="card product-card">
          <img src="upload/sepatu.jpg" class="card-img-top" alt="Hammock">
          <div class="card-body">
            <h5 class="card-title">sepatu</h5>
            <p class="price">Rp 15.000 / hari</p>
            <a href="login.php" class="btn btn-sewa">sewa sekarang</a>
          </div>
        </div>
      </div>
       <div class="col-md-4 col-sm-6">
        <div class="card product-card">
          <img src="upload/burton.jpg" class="card-img-top" alt="Hammock">
          <div class="card-body">
            <h5 class="card-title">burton gore tex mitten</h5>
            <p class="price">Rp 10.000 / hari</p>
            <a href="login.php" class="btn btn-sewa">sewa sekarang</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<footer>
  <p class="mb-0">© 2026 Outdoorkit | Adventure Starts Here</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
