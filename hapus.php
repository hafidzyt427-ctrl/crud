<?php
include_once("koneksi.php");
$result =mysqli_query($koneksi,"DELETE FROM peminjaman where kode_pinjam='".$_GET ['kode_pinjam']."'");
header ("location:index.php");
?>
