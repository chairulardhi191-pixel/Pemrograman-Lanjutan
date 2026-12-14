<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Dosen</title>
</head>
<body>
<?php
include "koneksi.php";

// Mengambil ID dari URL
$idhapus = $_GET['id'];

// Menjalankan perintah DELETE untuk menghapus data di database
$query = mysqli_query($connect, "DELETE FROM tb_dosen WHERE nidn='$idhapus'");

if ($query) {
    echo "<font color='green'><center>Penghapusan Data dengan NIDN $idhapus Berhasil!</center></font>";
    echo "<br>";
    echo "<center><a href='datadosen.php'>Oke</a></center>";
} else {
    echo "<font color='red'><center>ERROR: Penghapusan gagal!</center></font>";
    echo "<br>";
    echo "<center><a href='datadosen.php'>Kembali</a></center>";
}
?>
</body>
</html>
