<html>
<head>
    <title>menambah data</title>
</head>    
<body>
    <a href="index.php">kembali ke beranda</a>
    <br/><br/>
    <form action="simpandata.php" method="POST"name="form1">
        <table width ="20%" border="10">
        <tr>
                <td>kode_pinjam</td>
                <td><input type="text" name="kode_pinjam"</td>
            </tr>
        <tr>
                <td>kode_buku</td>
                <td><input type="text" name="kode_buku"</td>
            </tr>
            <tr>
                <td>judul_buku</td>
                <td><input type="text" name="judul_buku"</td>
            </tr>
            <tr>
                <td>npm</td>
                <td><input type="text" name="npm"</td>
            </tr>
            <tr>
               <td>nama_mahasiswa</td>
               <td><input type="text" name="nama_mahasiswa"</td> 
            </tr>
            <tr>
        <td></td>
        <td><input type="Submit" name="Submit" values="Simpan"></td>        
            </tr>
        </table>
    </form>
</body>
</html>