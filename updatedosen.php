<!DOCTYPE html>
<html lang="en">
<head>
    <title>Update Data</title>
</head>
<body>
    <?php
    //memanggil koneksi database
    include "koneksi.php";
    //deklarasi variabel
    $nidn = $_POST['textnidn'];
    $nama_dosen = $_POST['textnamadosen'];
    $jk = $_POST['selectjk'];
    $alamat = $_POST['textalamat'];
    $jabatan = $_POST['selectjabatan'];
    $hp = $_POST['texthp'];
    //query update data
    $query = mysqli_query($connect, "UPDATE tb_dosen SET nama_dosen='$nama_dosen', jk='$jk', alamat='$alamat' ,jabatan='$jabatan'
    , hp='$hp' WHERE nidn='$nidn' ")or die(mysqli_error($connect));
//logika jika penyimpanan berhasil
    if ($query) {
                echo "<center><h3 style='color:blue'>Update berhasil<h3></center>";
                echo "<center><a href='datadosen.php'>Oke</a></center>";
            } else {
                echo "<center><h3 style='color:red'>Edit data gagal<h3></center>";
                echo "<center><a href='datadosen.php'>Oke</a></center>";
    }
    ?>
</body>
</html>