<?php
include_once("koneksi.php");
if (isset($_GET['kode_pinjam'])) {
    $kode_pinjam = $_GET['kode_pinjam'];

    // Query untuk mengambil data berdasarkan kode_mobil
    $result = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE kode_pinjam = '$kode_pinjam'");

    // Cek apakah query berhasil dan data ditemukan
    if (mysqli_num_rows($result) > 0) {
        $d = mysqli_fetch_assoc($result);
        $kode_pinjam = $d['kode_pinjam'];
        $kode_buku = $d['kode_buku'];
        $judul_buku = $d['judul_buku'];
        $npm = $d['npm'];
        $nama_mahasiswa = $d['nama_mahasiswa']; // Pastikan kolom sesuai dengan tabel Anda
    } else {
        echo "Data tidak ditemukan untuk kode_pinjam: $kode_pinjam";
        exit();
    }
} else {
    echo "kode_pinjam tidak diberikan.";
    exit();
}
?>
<html>
<head>
<title>Edit peminjaman</title>
</head>
<body>
<a href="index.php">Kembali Ke Beranda</a><br><br>
<form action="updatedata.php" method="post" name="form1">
    <table border="1" cellpadding="5" cellspacing="0">
    <tr>
            <td>kode_pinjam</td>
            <td>
                <input type="text" name="kode_pinjam" value="<?php echo htmlspecialchars($kode_pinjam); ?>" readonly>
                <!-- Kolom ini readonly karena biasanya kode mobil tidak diubah -->
            </td>
        </tr>
    <tr>
            <td>kode_buku</td>
            <td>
                <input type="text" name="kode_buku" value="<?php echo htmlspecialchars($kode_buku); ?>" readonly>
                <!-- Kolom ini readonly karena biasanya kode mobil tidak diubah -->
            </td>
        </tr>
    <tr>
            <td>judul_buku</td>
            <td>
                <input type="text" name="judul_buku" value="<?php echo htmlspecialchars($judul_buku); ?>" readonly>
                <!-- Kolom ini readonly karena biasanya kode mobil tidak diubah -->
            </td>
        </tr>
        <tr>
            <td>npm</td>
            <td>
                <input type="text" name="npm" value="<?php echo htmlspecialchars($npm); ?>" readonly>
                <!-- Kolom ini readonly karena biasanya kode mobil tidak diubah -->
            </td>
        </tr>
        <tr>
            <td>nama_mahasiswa</td>
            <td>
                <input type="text" name="nama_mahasiswa" value="<?php echo htmlspecialchars($nama_mahasiswa); ?>" required>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: center;">
                <input type="submit" name="submit" value="Update">
            </td>
        </tr>
    </table>
</form>
</form>
</body>
</html>        
                       
