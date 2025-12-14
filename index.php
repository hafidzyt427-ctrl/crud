<html>
<head>
    <title>Menampilkan Tabel Dari Database</title>
</head>
<body>
    <a href="tambahdata.php">Tambah Data</a>
    <h2>perpustakaan</h2> 
    <br>
    <table border="20">
        <tr>
            <th>kode_pinjam</th>
            <th>kode_buku</th>
            <th>judul_buku</th>
            <th>npm</th>
            <th>nama_mahasiswa</th>
        </tr>
        <?php
        include 'koneksi.php';
        $data = mysqli_query($koneksi, "SELECT * FROM peminjaman");
        while ($d = mysqli_fetch_array($data)) {
            ?>
            <tr>
                <td><?php echo $d['kode_pinjam']; ?></td>
                <td><?php echo $d['kode_buku']; ?></td>
                <td><?php echo $d['judul_buku']; ?></td>
                <td><?php echo $d['npm']; ?></td>
                <td><?php echo $d['nama_mahasiswa']; ?></td>
                <td>
                    <a class="edit" href="edit.php?kode_pinjam=<?php
                    echo $d['kode_pinjam'];?>">edit</a> |
                    <a class="hapus" href="hapus.php?kode_pinjam=<?php
                    echo $d['kode_pinjam'];?>">hapus</a>
                <td>    
                    
        </tr>
        <?php
        }
        ?>
    </table>
</body>
</html>
