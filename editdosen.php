<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Dosen</title>

</head>
<body>
    <?php
include "koneksi.php";
$id=$_GET['id'];
$query=mysqli_query($connect,"SELECT * FROM tb_dosen WHERE nidn='$id' ");
$data=mysqli_fetch_array($query);
?>
<h3>Form Edit Data Dosen</h3>
<form name="form1" method="POST" action="updatedosen.php">
	<label>NIDN</label><br>
	<input type="text" name="textnidn" value="<?=$data['nidn'];?>"><br>
	<label>Nama Dosen</label><br>
	<input type="text" name="textnamadosen" value="<?=$data['nama_dosen'];?>"><br><br>
	<label>Jenis Kelamin</label><br>
	<select name="selectjk">
		<option value="0">Pilih Jenis Kelamin</option>
		<option value="Laki-laki">Laki-laki</option>
		<option value="Perempuan">Perempuan</option>
	</select><br><br>
	<label>Alamat</label><br>
	<textarea cols="35" rows="2" name="textalamat"><?=$data['alamat'];?></textarea><br>
	<label>Jabatan</label><br>
	<select name="selectjabatan">
		<option value="Dosen Tetap">Dosen Tetap</option>
		<option value="Dosen Tidak Tetap">Dosen Tidak Tetap</option>
	</select><br><br>
	<label>Nomor HP</label><br>
	<input type="text" name="texthp" value="<?=$data['hp'];?>"><br><br>
	<input type="submit" name="btnsubmit" value="Update Data">
	<input type="button" value="Batal" onclick="self.history.back();">
</form>
</body>
</html>