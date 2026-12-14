<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simpan Data</title>
</head>
<body>
    <?php
    include "koneksi.php";
    //deklarasi variabel
    $nidn = $_POST['textnidn'];
    $nama_dosen = $_POST['textnamadosen'];
    $jk = $_POST['selectjk'];
    $alamat = $_POST['textalamat'];
    $jabatan = $_POST['selectjabatan'];
    $hp = $_POST['texthp'];
    //query simpan data
    $query = mysqli_query($connect, "INSERT INTO tb_dosen (nidn, nama_dosen, jk, alamat, jabatan, hp) 
    VALUES ('$nidn', '$nama_dosen', '$jk', '$alamat', '$jabatan', '$hp')");
    //logika jika penyimpanan berhasil
    if ($query) {
        echo "<font color='green'><center>Data dengan NIDN $nidn Berhasil Disimpan!</center></font>";
        echo "<br>";
        echo "<center><a href='datadosen.php'>Oke</a></center>";
    } else {
        echo "<font color='red'><center>ERROR: Data Gagal Disimpan!</center></font>";
        echo "<br>";
        echo "<center><a href='datadosen.php'>Kembali</a></center>";
    }
    ?>

</body>
</html>