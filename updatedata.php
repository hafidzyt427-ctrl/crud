<?php
    include_once("koneksi.php");
    $kode_pinjam=$_POST['kode_pinjam'];
    $kode_buku=$_POST['kode_buku'];
    $judul_buku=$_POST['judul_buku'];
    $npm=$_POST['npm'];
    $nama_mahasiswa=$_POST['nama_mahasiswa'];
    $result=mysqli_query($koneksi,
    "UPDATE peminjaman SET kode_pinjam='$kode_pinjam', kode_buku='$kode_buku', judul_buku='$judul_buku',npm='$npm', nama_mahasiswa='$nama_mahasiswa' WHERE kode_pinjam='$kode_pinjam'");
    echo "Data perpustakaan berhasil di updet.<a href='index.php'>Lihat Data</a>";
?>