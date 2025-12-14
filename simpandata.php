<?php
include 'koneksi.php';
$kode_pinjam=$_POST['kode_pinjam'];
$kode_buku=$_POST['kode_buku'];
$judul_buku=$_POST['judul_buku'];
$npm=$_POST['npm'];
$nama_mahasiswa=$_POST['nama_mahasiswa'];
$result=mysqli_query($koneksi,"INSERT INTO peminjaman (kode_pinjam, kode_buku, judul_buku, npm, nama_mahasiswa)
VALUES ('$kode_pinjam','$kode_buku','$judul_buku','$npm','$nama_mahasiswa')");
echo "Berhasil Menambahkan Data.<a href='index.php'>Lihat Data</a>";
?>