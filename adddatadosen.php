<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Dosen</title>
</head>
<body>
    <h3>form Input Data Dosen</h3>
    <form name="form1" method="POST" action="simpandosen.php">
        <label>NIDN</label><br>
        <input type="text" name="textnidn"><br><br>
        <label>Nama Dosen</label><br>
        <input type="text" name="textnamadosen"><br><br>
        <label>Jenis Kelamin</label><br>
        <select name="selectjk">
            <option value="">--Pilih Jenis Kelamin--</option>
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
        </select><br><br>
        <label>Alamat</label><br>
        <textarea name="textalamat" cols="35" rows="2"></textarea><br><br>
        <label>Jabatan</label><br>
        <select name="selectjabatan">
            <option value="">--Pilih Jabatan--</option>
            <option value="Dosen Tetap">Dosen Tetap</option>
            <option value="Dosen Tidak Tetap">Dosen Tidak Tetap</option>
        </select><br><br>
        <label>Nomor HP</label><br>
        <input type="text" name="texthp"><br><br>
        <input type="submit" name="btnsubmit" value="Simpan Data">
        <input type="reset" name="" value="Reset">
    </form>
            
</body>
</html>