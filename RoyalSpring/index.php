<?php
include "koneksi.php";

// Mengambil data rumah
$dataRumah = mysqli_query($conn, "SELECT * FROM rumah ORDER BY id ASC");

// Statistik
$total = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM rumah"));
$tersedia = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM rumah WHERE status='Tersedia'"));
$booking = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM rumah WHERE status='Booking'"));
$terjual = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM rumah WHERE status='Terjual'"));
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Royal Spring Residence</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<!-- ===========================
     NAVBAR
=========================== -->

<nav class="navbar navbar-expand-lg navbar-dark bg-success sticky-top">

<div class="container">

<a class="navbar-brand fw-bold" href="#">

🏡 Royal Spring

</a>

<button

class="navbar-toggler"

type="button"

data-bs-toggle="collapse"

data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">

<a class="nav-link active" href="#">

Home

</a>

</li>

<li class="nav-item">

<a class="nav-link" href="#tentang">

Tentang

</a>

</li>

<li class="nav-item">

<a class="nav-link" href="#keunggulan">

Keunggulan

</a>

</li>

<li class="nav-item">

<a class="nav-link" href="#rumah">

Rumah

</a>

</li>

<li class="nav-item">

<a class="nav-link" href="#kontak">

Kontak

</a>

</li>

<li class="nav-item ms-3">

<a href="login.php" class="btn btn-warning">

Admin Login

</a>

</li>

</ul>

</div>

</div>

</nav>

<!-- ===========================
     HERO
=========================== -->

<section class="hero">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6">

<h1>

Royal Spring Residence

</h1>

<p>

Perumahan modern dengan konsep hijau,
aman, nyaman, serta lokasi strategis
untuk keluarga masa kini.

</p>

<a

href="#rumah"

class="btn btn-success">

Lihat Rumah

</a>

<a

href="login.php"

class="btn btn-outline-success">

Masuk Dashboard

</a>

</div>

<div class="col-lg-6 text-center">

<img

src="assets/img/banner.jpg"

class="img-fluid"

alt="Royal Spring">

</div>

</div>

</div>

</section>

<!-- ===========================
     TENTANG
=========================== -->

<section id="tentang">

<div class="container">

<h2 class="text-center">

Tentang Royal Spring

</h2>

<p class="text-center">

Royal Spring Residence merupakan
perumahan modern yang menghadirkan
lingkungan hijau, sistem keamanan
24 jam, jalan yang luas, taman bermain,
serta fasilitas umum yang lengkap.

Kami berkomitmen memberikan
hunian berkualitas bagi setiap keluarga.

</p>

</div>

</section>

<!-- ===========================
     KEUNGGULAN
=========================== -->

<section id="keunggulan" class="bg-light">

<div class="container">

<h2 class="text-center">

Keunggulan Kami

</h2>

<div class="row g-4">

<div class="col-md-3">

<div class="card h-100">

<div class="card-body text-center">

<i class="fa-solid fa-house fa-3x text-success mb-3"></i>

<h5>Hunian Modern</h5>

<p>

Desain minimalis dan elegan.

</p>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card h-100">

<div class="card-body text-center">

<i class="fa-solid fa-shield-halved fa-3x text-success mb-3"></i>

<h5>Keamanan 24 Jam</h5>

<p>

Security dan CCTV aktif setiap hari.

</p>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card h-100">

<div class="card-body text-center">

<i class="fa-solid fa-tree fa-3x text-success mb-3"></i>

<h5>Lingkungan Asri</h5>

<p>

Banyak ruang terbuka hijau.

</p>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card h-100">

<div class="card-body text-center">

<i class="fa-solid fa-road fa-3x text-success mb-3"></i>

<h5>Akses Strategis</h5>

<p>

Dekat pusat kota dan fasilitas umum.

</p>

</div>

</div>

</div>

</div>

</div>

</section>

<!-- ===========================
     DAFTAR RUMAH
=========================== -->

<section id="rumah">

<div class="container">

<h2 class="text-center mb-4">

Daftar Rumah

</h2>

<div class="table-responsive">

<table class="table table-bordered table-hover">

<thead class="table-success">

<tr>

<th>No</th>

<th>Blok</th>

<th>Tipe</th>

<th>Harga</th>

<th>Status</th>

</tr>

</thead>

<tbody>

<?php
$no=1;
while($r=mysqli_fetch_assoc($dataRumah)){
?>

<tr>

<td><?= $no++; ?></td>

<td><?= $r['blok']; ?></td>

<td><?= $r['tipe']; ?></td>

<td>

Rp <?= number_format($r['harga'],0,",","."); ?>

</td>

<td>

<?php

if($r['status']=="Tersedia"){

echo "<span class='badge bg-success'>Tersedia</span>";

}elseif($r['status']=="Booking"){

echo "<span class='badge bg-warning text-dark'>Booking</span>";

}else{

echo "<span class='badge bg-danger'>Terjual</span>";

}

?>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</section>

<!-- ===========================
     STATISTIK
=========================== -->

<section class="bg-light">

<div class="container">

<h2 class="text-center">

Statistik Royal Spring

</h2>

<div class="row mt-5">

<div class="col-md-3">

<div class="stat-card bg-total">

<h1><?= $total; ?></h1>

<p>Total Rumah</p>

</div>

</div>

<div class="col-md-3">

<div class="stat-card bg-tersedia">

<h1><?= $tersedia; ?></h1>

<p>Tersedia</p>

</div>

</div>

<div class="col-md-3">

<div class="stat-card bg-booking">

<h1><?= $booking; ?></h1>

<p>Booking</p>

</div>

</div>

<div class="col-md-3">

<div class="stat-card bg-terjual">

<h1><?= $terjual; ?></h1>

<p>Terjual</p>

</div>

</div>

</div>

</div>

</section>

<!-- ===========================
     TESTIMONI
=========================== -->

<section>

<div class="container">

<h2 class="text-center">

Testimoni Pembeli

</h2>

<div class="row mt-4">

<div class="col-md-4">

<div class="card">

<div class="card-body">

⭐⭐⭐⭐⭐

<h5 class="mt-3">

Andi Saputra

</h5>

<p>

Rumahnya nyaman,
lingkungan bersih,
dan keamanan sangat baik.

</p>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card">

<div class="card-body">

⭐⭐⭐⭐⭐

<h5 class="mt-3">

Nur Aisyah

</h5>

<p>

Lokasi strategis,
dekat sekolah,
dan fasilitas lengkap.

</p>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card">

<div class="card-body">

⭐⭐⭐⭐⭐

<h5 class="mt-3">

Fajar Rahman

</h5>

<p>

Pelayanan developer
sangat memuaskan.

</p>

</div>

</div>

</div>

</div>

</div>

</section>

<!-- ===========================
     HUBUNGI KAMI
=========================== -->

<section id="kontak" class="bg-light">

<div class="container">

<h2 class="text-center">

Hubungi Kami

</h2>

<div class="row mt-5">

<div class="col-lg-6">

<form>

<div class="mb-3">

<label>Nama Lengkap</label>

<input
type="text"
class="form-control"
placeholder="Masukkan Nama">

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
class="form-control"
placeholder="Masukkan Email">

</div>

<div class="mb-3">

<label>Pesan</label>

<textarea
class="form-control"
rows="5"
placeholder="Tulis pesan..."></textarea>

</div>

<button
type="submit"
class="btn btn-success">

Kirim Pesan

</button>

</form>

</div>

<div class="col-lg-6">

<h4>

Royal Spring Residence

</h4>

<p>

<i class="fa-solid fa-location-dot text-success"></i>

Jl. Royal Spring No.1,
Makassar

</p>

<p>

<i class="fa-solid fa-phone text-success"></i>

0812-3456-7890

</p>

<p>

<i class="fa-solid fa-envelope text-success"></i>

royalspring@gmail.com

</p>

<p>

<i class="fa-solid fa-clock text-success"></i>

Senin - Sabtu

08.00 - 17.00

</p>

<iframe

src="https://www.google.com/maps?q=Makassar&output=embed"

width="100%"

height="280"

style="border:0;border-radius:12px;"

loading="lazy">

</iframe>

</div>

</div>

</div>

</section>

<!-- ===========================
     FOOTER
=========================== -->

<footer>

<div class="container">

<h3>

🏡 Royal Spring Residence

</h3>

<p>

Hunian Modern, Aman, Nyaman, dan Berkualitas

</p>

<hr>

<p>

© 2026 Royal Spring Residence

</p>

</div>

</footer>

<!-- Tombol Back To Top -->

<button

id="btnTop"

onclick="kembaliKeAtas()"

class="btn btn-success"

style="

display:none;

position:fixed;

bottom:20px;

right:20px;

border-radius:50%;

width:55px;

height:55px;

z-index:999;

">

<i class="fa-solid fa-arrow-up"></i>

</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="assets/js/script.js"></script>

</body>

</html>