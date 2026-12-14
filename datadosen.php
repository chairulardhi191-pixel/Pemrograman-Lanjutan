<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Dosen</title>
</head>
<body>
    <a href="adddatadosen.php">+ Tambah Data Dosen</a>
    <br><br>
    <h3></h3>
    <table width="100%" border="1">
        <tr>
            <td>#</td>
            <td>NIDN</td>
            <td>Nama Dosen</td>
            <td>Jenis Kelamin</td>
            <td>Alamat</td>
            <td>jabatan</td>
            <td>Nomor HP</td>
            <td>Action</td>
        </tr>

<?php
include "koneksi.php";
//mengambil data dari data database
$no = 0;
$query =  mysqli_query ($connect, "SELECT * FROM tb_dosen");
while  ($data  = mysqli_fetch_array($query)){
    //echo "$data[nidn] $data[nama_dosen] $data[alamat] <br>";
$no++;
?>
    <tr>
        <td><?php echo $no;?></td>
        <td><?php echo $data['nidn'];?></td>
        <td><?php echo $data['nama_dosen'];?></td>
        <td><?php echo $data['jk'];?></td>
        <td><?php echo $data['alamat'];?></td>
        <td><?php echo $data['jabatan'];?></td>
        <td><?php echo $data['hp'];?></td>
       <td>
            <a href="editdosen.php?id=<?php echo $data['nidn'];?>">Edit</a>&nbsp;&nbsp;
            <a href="hapusdosen.php?id=<?php echo $data['nidn'];?>">Hapus</a>
        </td>
    </tr>
 <?php   
 }
 ?>
</body>
</html>