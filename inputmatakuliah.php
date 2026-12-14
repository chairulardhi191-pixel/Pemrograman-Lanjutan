<?php
include 'koneksi.php';

if (isset($_POST['btnsubmit'])) {
    $kode_mk       = mysqli_real_escape_string($connect, $_POST['textkodemk']);
    $nama_mk       = mysqli_real_escape_string($connect, $_POST['textnamamk']);
    $sks_teori     = (int) $_POST['textsksteori'];
    $sks_praktikum = (int) $_POST['textskspraktikum'];
    $total_sks     = $sks_teori + $sks_praktikum;
    $semester      = (int) $_POST['selectsemester'];

    $cek = mysqli_query($connect, "SELECT kode_mk FROM tb_matakuliah WHERE kode_mk = '$kode_mk'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Kode Mata Kuliah sudah terdaftar!');</script>";
    } else {
        $query = "INSERT INTO tb_matakuliah (kode_mk, nama_mk, sks_teori, sks_praktikum, total_sks, semester) 
                  VALUES ('$kode_mk', '$nama_mk', '$sks_teori', '$sks_praktikum', '$total_sks', '$semester')";
        
        if (mysqli_query($connect, $query)) {
            echo "<script>alert('Data berhasil disimpan!'); window.location='datamatakuliah.php';</script>";
        } else {
            echo "<script>alert('Gagal menyimpan data: " . mysqli_error($connect) . "');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Mata Kuliah</title>
</head>
<body>
    <h3>Form Input Data Mata Kuliah</h3>
    <form name="form1" method="POST" action="">
        <label>Kode Mata Kuliah</label><br>
        <input type="text" name="textkodemk" required maxlength="10"><br><br>

        <label>Nama Mata Kuliah</label><br>
        <input type="text" name="textnamamk" required maxlength="100"><br><br>

        <label>SKS Teori</label><br>
        <input type="number" name="textsksteori" min="0" max="6" value="0" required><br><br>

        <label>SKS Praktikum</label><br>
        <input type="number" name="textskspraktikum" min="0" max="6" value="0" required><br><br>

        <label>Semester</label><br>
        <select name="selectsemester" required>
            <option value="">Pilih Semester</option>
            <?php for ($i = 1; $i <= 8; $i++) : ?>
                <option value="<?= $i; ?>">Semester <?= $i; ?></option>
            <?php endfor; ?>
        </select><br><br>

        <input type="submit" name="btnsubmit" value="Simpan Data">
        <input type="reset" value="Reset">
        <a href="datamatakuliah.php">Kembali</a>
    </form>
</body>
</html>
