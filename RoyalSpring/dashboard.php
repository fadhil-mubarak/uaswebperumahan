<?php
session_start();
include "koneksi.php";

// ======================================
// CEK LOGIN
// ======================================

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// ======================================
// TAMBAH DATA RUMAH
// ======================================

if (isset($_POST['simpan'])) {

    $blok = mysqli_real_escape_string($conn, $_POST['blok']);
    $tipe = mysqli_real_escape_string($conn, $_POST['tipe']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $cek = mysqli_query($conn, "SELECT * FROM rumah WHERE blok='$blok'");

    if (mysqli_num_rows($cek) > 0) {

        echo "
        <script>
        window.onload=function(){
            Swal.fire({
                icon:'error',
                title:'Gagal',
                text:'Blok rumah sudah ada!'
            });
        }
        </script>";

    } else {

        mysqli_query($conn, "INSERT INTO rumah(blok,tipe,harga,status)
        VALUES('$blok','$tipe','$harga','$status')");

        echo "
        <script>
        window.onload=function(){
            Swal.fire({
                icon:'success',
                title:'Berhasil',
                text:'Data rumah berhasil ditambahkan',
                timer:1800,
                showConfirmButton:false
            }).then(()=>{
                window.location='dashboard.php';
            });
        }
        </script>";

    }

}

// ======================================
// HAPUS DATA
// ======================================

if (isset($_GET['hapus'])) {

    $id = $_GET['hapus'];

    mysqli_query($conn, "DELETE FROM rumah WHERE id='$id'");

    echo "
    <script>
    window.onload=function(){
        Swal.fire({
            icon:'success',
            title:'Berhasil',
            text:'Data berhasil dihapus',
            timer:1800,
            showConfirmButton:false
        }).then(()=>{
            window.location='dashboard.php';
        });
    }
    </script>";

}

// ======================================
// EDIT DATA
// ======================================

$edit = false;

$id = "";
$blok = "";
$tipe = "";
$harga = "";
$status = "";

if (isset($_GET['edit'])) {

    $edit = true;

    $id = $_GET['edit'];

    $ambil = mysqli_query($conn, "SELECT * FROM rumah WHERE id='$id'");

    $row = mysqli_fetch_assoc($ambil);

    $blok = $row['blok'];
    $tipe = $row['tipe'];
    $harga = $row['harga'];
    $status = $row['status'];

}

// ======================================
// UPDATE DATA
// ======================================

if (isset($_POST['update'])) {

    $id = $_POST['id'];

    $blok = mysqli_real_escape_string($conn,$_POST['blok']);
    $tipe = mysqli_real_escape_string($conn,$_POST['tipe']);
    $harga = mysqli_real_escape_string($conn,$_POST['harga']);
    $status = mysqli_real_escape_string($conn,$_POST['status']);

    mysqli_query($conn,"UPDATE rumah SET

    blok='$blok',

    tipe='$tipe',

    harga='$harga',

    status='$status'

    WHERE id='$id'");

    echo "
    <script>
    window.onload=function(){
        Swal.fire({
            icon:'success',
            title:'Berhasil',
            text:'Data berhasil diperbarui',
            timer:1800,
            showConfirmButton:false
        }).then(()=>{
            window.location='dashboard.php';
        });
    }
    </script>";

}

// ======================================
// STATISTIK
// ======================================

$total = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM rumah"));

$tersedia = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM rumah WHERE status='Tersedia'"));

$booking = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM rumah WHERE status='Booking'"));

$terjual = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM rumah WHERE status='Terjual'"));

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin | Royal Spring</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body>

<!-- ==========================
     NAVBAR
========================== -->

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow">

<div class="container">

<a class="navbar-brand fw-bold">

🏡 Royal Spring Admin

</a>

<div class="d-flex align-items-center">

<span class="text-white me-3">

<i class="fa-solid fa-user"></i>

<?= $_SESSION['username']; ?>

</span>

<button

onclick="logout('logout.php')"

class="btn btn-warning">

<i class="fa-solid fa-right-from-bracket"></i>

Logout

</button>

</div>

</div>

</nav>

<!-- ==========================
     CONTAINER
========================== -->

<div class="container my-5">

<h2 class="dashboard-title">

Dashboard Manajemen Perumahan

</h2>

<p class="text-muted">

Kelola seluruh data rumah Royal Spring Residence.

</p>

<hr>

<!-- ==========================
     CARD STATISTIK
========================== -->

<div class="row g-4 mb-5">

<div class="col-md-3">

<div class="stat-card bg-total">

<h1><?= $total ?></h1>

<p>Total Rumah</p>

</div>

</div>

<div class="col-md-3">

<div class="stat-card bg-tersedia">

<h1><?= $tersedia ?></h1>

<p>Tersedia</p>

</div>

</div>

<div class="col-md-3">

<div class="stat-card bg-booking">

<h1><?= $booking ?></h1>

<p>Booking</p>

</div>

</div>

<div class="col-md-3">

<div class="stat-card bg-terjual">

<h1><?= $terjual ?></h1>

<p>Terjual</p>

</div>

</div>

</div>

<!-- ==========================
     FORM TAMBAH / EDIT
========================== -->

<div class="card shadow">

<div class="card-header bg-success text-white">

<h4>

<?php

if($edit){

echo "<i class='fa fa-edit'></i> Edit Data Rumah";

}else{

echo "<i class='fa fa-plus-circle'></i> Tambah Data Rumah";

}

?>

</h4>

</div>

<div class="card-body">

<form method="POST">

<?php if($edit){ ?>

<input

type="hidden"

name="id"

value="<?= $id; ?>">

<?php } ?>

<div class="row">

<div class="col-md-3 mb-3">

<label>

Blok Rumah

</label>

<input

type="text"

name="blok"

class="form-control"

placeholder="Contoh A1"

value="<?= $blok; ?>"

required>

</div>

<div class="col-md-3 mb-3">

<label>

Tipe Rumah

</label>

<select

name="tipe"

id="tipe"

class="form-select"

onchange="pilihHarga()"

required>

<option value="">Pilih Tipe</option>

<option value="36"

<?= ($tipe=="36")?"selected":""; ?>>

36

</option>

<option value="45"

<?= ($tipe=="45")?"selected":""; ?>>

45

</option>

<option value="60"

<?= ($tipe=="60")?"selected":""; ?>>

60

</option>

<option value="90"

<?= ($tipe=="90")?"selected":""; ?>>

90

</option>

</select>

</div>

<div class="col-md-3 mb-3">

<label>

Harga

</label>

<input

type="number"

name="harga"

id="harga"

class="form-control"

value="<?= $harga; ?>"

readonly

required>

</div>

<div class="col-md-3 mb-3">

<label>

Status

</label>

<select

name="status"

class="form-select"

required>

<option value="Tersedia"

<?= ($status=="Tersedia")?"selected":""; ?>>

Tersedia

</option>

<option value="Booking"

<?= ($status=="Booking")?"selected":""; ?>>

Booking

</option>

<option value="Terjual"

<?= ($status=="Terjual")?"selected":""; ?>>

Terjual

</option>

</select>

</div>

</div>

<div class="mt-3">

<?php if($edit){ ?>

<button

type="submit"

name="update"

class="btn btn-primary">

<i class="fa-solid fa-floppy-disk"></i>

Update Data

</button>

<a

href="dashboard.php"

class="btn btn-secondary">

Batal

</a>

<?php }else{ ?>

<button

type="submit"

name="simpan"

class="btn btn-success">

<i class="fa-solid fa-plus"></i>

Simpan Data

</button>

<button

type="reset"

class="btn btn-warning">

Reset

</button>

<?php } ?>

</div>

</form>

</div>

</div>

<br>

<!-- ==========================
     PENCARIAN DATA
========================== -->

<div class="row mb-3">

    <div class="col-md-6">

        <input
            type="text"
            id="cari"
            class="form-control"
            placeholder="🔍 Cari berdasarkan blok, tipe atau status..."
            onkeyup="cariData()">

    </div>

    <div class="col-md-6 text-end">

        <span class="badge bg-success fs-6">

            Total Data :
            <?= $total; ?>

        </span>

    </div>

</div>

<!-- ==========================
     TABEL DATA
========================== -->

<div class="card shadow">

<div class="card-header bg-success text-white">

<h4>

<i class="fa-solid fa-table"></i>

Data Rumah Royal Spring

</h4>

</div>

<div class="card-body">

<div class="table-responsive">

<table

class="table table-bordered table-hover align-middle"

id="tabelRumah">

<thead class="table-success">

<tr>

<th width="60">No</th>

<th>Blok</th>

<th>Tipe</th>

<th>Harga</th>

<th>Status</th>

<th width="220">

Aksi

</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

$data=mysqli_query($conn,

"SELECT * FROM rumah ORDER BY id DESC");

while($r=mysqli_fetch_assoc($data)){

?>

<tr>

<td>

<?= $no++; ?>

</td>

<td>

<?= $r['blok']; ?>

</td>

<td>

Tipe <?= $r['tipe']; ?>

</td>

<td>

Rp <?= number_format($r['harga'],0,",","."); ?>

</td>

<td>

<?php

if($r['status']=="Tersedia"){

?>

<span class="badge bg-success">

Tersedia

</span>

<?php

}elseif($r['status']=="Booking"){

?>

<span class="badge bg-warning text-dark">

Booking

</span>

<?php

}else{

?>

<span class="badge bg-danger">

Terjual

</span>

<?php

}

?>

</td>

<td>

<a

href="dashboard.php?edit=<?= $r['id']; ?>"

class="btn btn-primary btn-sm">

<i class="fa-solid fa-pen"></i>

Edit

</a>

<button

onclick="konfirmasiHapus('dashboard.php?hapus=<?= $r['id']; ?>')"

class="btn btn-danger btn-sm">

<i class="fa-solid fa-trash"></i>

Hapus

</button>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</div>

</div>

<hr class="mt-5">

<div class="alert alert-success">

<h5>

<i class="fa-solid fa-circle-info"></i>

Informasi

</h5>

<p class="mb-1">

• Gunakan menu <b>Tambah Data Rumah</b> untuk menambahkan rumah baru.

</p>

<p class="mb-1">

• Klik <b>Edit</b> untuk mengubah data rumah.

</p>

<p class="mb-1">

• Klik <b>Hapus</b> untuk menghapus data rumah.

</p>

<p class="mb-0">

• Harga akan otomatis mengikuti tipe rumah.

</p>

</div>

<!-- ==========================
     FOOTER
========================== -->

<footer class="bg-success text-white mt-5">

<div class="container py-4">

<div class="row">

<div class="col-md-6">

<h4>

🏡 Royal Spring Residence

</h4>

<p>

Sistem Manajemen Perumahan Roayal Spring Residence.

</p>

</div>

<div class="col-md-6 text-md-end">

<p>

<b>Admin :</b>

<?= $_SESSION['username']; ?>

</p>

<p>

Tanggal :

<?= date("d F Y"); ?>

</p>

<p>

Jam :

<?= date("H:i"); ?> WITA

</p>

</div>

</div>

<hr>

<div class="text-center">

© <?= date("Y"); ?> Royal Spring Residence

</div>

</div>

</footer>

<!-- ==========================
     BACK TO TOP
========================== -->

<button

id="btnTop"

class="btn btn-success"

onclick="kembaliKeAtas()"

style="

display:none;

position:fixed;

bottom:20px;

right:20px;

width:55px;

height:55px;

border-radius:50%;

z-index:999;

">

<i class="fa-solid fa-arrow-up"></i>

</button>

<!-- Bootstrap -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- SweetAlert -->

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- JavaScript -->

<script src="assets/js/script.js"></script>

<script>

/* ==========================
   SET HARGA OTOMATIS
========================== */

window.onload=function(){

    pilihHarga();

}

</script>

</body>

</html>