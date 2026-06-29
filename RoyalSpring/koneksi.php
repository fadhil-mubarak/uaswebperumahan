<?php

// ======================================
// KONEKSI DATABASE ROYAL SPRING
// ======================================

$host = "localhost";
$user = "root";
$password = "";
$database = "db_royal_spring";

// Membuat koneksi
$conn = mysqli_connect($host, $user, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal : " . mysqli_connect_error());
}

// Mengatur timezone
date_default_timezone_set('Asia/Makassar');

?>