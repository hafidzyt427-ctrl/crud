<?php
$host = "localhost"; // Nama host, biasanya localhost
$username = "root"; // Username database Anda
$password = ""; // 
$database = "db_perpustakaan"; 

// Membuat koneksi ke database
$koneksi = mysqli_connect($host, $username, $password, $database);

// Memeriksa koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>