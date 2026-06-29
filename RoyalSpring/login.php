<?php
session_start();
include "koneksi.php";

// Jika sudah login
if(isset($_SESSION['login'])){
    header("Location: dashboard.php");
    exit;
}

// =======================
// PROSES LOGIN
// =======================

if(isset($_POST['login'])){

    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $password = mysqli_real_escape_string($conn,$_POST['password']);

    $query = mysqli_query($conn,"SELECT * FROM users
        WHERE username='$username'
        AND password='$password'");

    if(mysqli_num_rows($query)>0){

        $data = mysqli_fetch_assoc($query);

        $_SESSION['login']=true;
        $_SESSION['username']=$data['username'];

        echo "
        <script>
        document.addEventListener('DOMContentLoaded',function(){

            Swal.fire({
                icon:'success',
                title:'Login Berhasil',
                text:'Selamat Datang ".$data['username']."',
                showConfirmButton:false,
                timer:1800

            }).then(()=>{
                window.location='dashboard.php';
            });

        });
        </script>
        ";

    }else{

        echo "
        <script>
        document.addEventListener('DOMContentLoaded',function(){

            Swal.fire({
                icon:'error',
                title:'Login Gagal',
                text:'Username atau Password Salah!'
            });

        });
        </script>
        ";

    }

}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login Admin | Royal Spring</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body class="login-page">

<div class="login-box">

<h2 class="text-center text-success mb-2">
🏡 Royal Spring
</h2>

<p class="text-center text-muted mb-4">
Silakan Login Sebagai Admin
</p>

<form method="POST">

<div class="mb-3">

<label class="form-label">
Username
</label>

<input
type="text"
id="username"
name="username"
class="form-control"
placeholder="Masukkan Username"
required>

</div>

<div class="mb-3">

<label class="form-label">
Password
</label>

<div class="input-group">

<input
type="password"
id="password"
name="password"
class="form-control"
placeholder="Masukkan Password"
required>

<button
type="button"
class="btn btn-outline-secondary"
onclick="lihatPassword()">

<i id="iconPassword" class="fa-solid fa-eye"></i>

</button>

</div>

</div>

<div class="d-grid">

<button
type="submit"
name="login"
class="btn btn-success btn-lg">

<i class="fa-solid fa-right-to-bracket"></i>

Login

</button>

</div>

<div class="text-center mt-3">

<a
href="index.php"
class="btn btn-outline-success">

<i class="fa-solid fa-house"></i>

Kembali ke Beranda

</a>

</div>

<hr>

<div class="text-center text-muted">

<small>
© 2026 Royal Spring Residence
</small>

</div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Javascript -->
<script src="assets/js/script.js"></script>

</body>
</html>