<?php
include 'koneksi.php';

if (!isset($_GET['kode'])) {
    header("Location: datamatakuliah.php");
    exit;
}

$kode_lama = mysqli_real_escape_string($connect, $_GET['kode']);
$result = mysqli_query($connect, "SELECT * FROM tb_matakuliah WHERE kode_mk = '$kode_lama'");
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='datamatakuliah.php';</script>";
    exit;
}

if (isset($_POST['btnupdate'])) {
    $nama_mk       = mysqli_real_escape_string($connect, $_POST['textnamamk']);
    $sks_teori     = (int) $_POST['textsksteori'];
    $sks_praktikum = (int) $_POST['textskspraktikum'];
    $total_sks     = $sks_teori + $sks_praktikum;
    $semester      = (int) $_POST['selectsemester'];

    $query = "UPDATE tb_matakuliah SET 
                nama_mk = '$nama_mk', 
                sks_teori = '$sks_teori', 
                sks_praktikum = '$sks_praktikum', 
                total_sks = '$total_sks', 
                semester = '$semester' 
              WHERE kode_mk = '$kode_lama'";
    
    if (mysqli_query($connect, $query)) {
        echo "<script>alert('Data berhasil diupdate!'); window.location='datamatakuliah.php';</script>";
    } else {
        echo "<script>alert('Gagal mengupdate data: " . mysqli_error($connect) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Mata Kuliah</title>
</head>
<body>
    <h3>Form Edit Data Mata Kuliah</h3>
    <form name="form1" method="POST" action="">
        <label>Kode Mata Kuliah</label><br>
        <input type="text" name="textkodemk" value="<?= htmlspecialchars($data['kode_mk']); ?>" readonly style="background-color: #eee;"><br><br>

        <label>Nama Mata Kuliah</label><br>
        <input type="text" name="textnamamk" value="<?= htmlspecialchars($data['nama_mk']); ?>" required maxlength="100"><br><br>

        <label>SKS Teori</label><br>
        <input type="number" name="textsksteori" value="<?= htmlspecialchars($data['sks_teori']); ?>" min="0" max="6" required><br><br>

        <label>SKS Praktikum</label><br>
        <input type="number" name="textskspraktikum" value="<?= htmlspecialchars($data['sks_praktikum']); ?>" min="0" max="6" required><br><br>

        <label>Semester</label><br>
        <select name="selectsemester" required>
            <option value="">Pilih Semester</option>
            <?php for ($i = 1; $i <= 8; $i++) : ?>
                <option value="<?= $i; ?>" <?= ($data['semester'] == $i) ? 'selected' : ''; ?>>Semester <?= $i; ?></option>
            <?php endfor; ?>
        </select><br><br>

        <input type="submit" name="btnupdate" value="Update Data">
        <a href="datamatakuliah.php">Batal</a>
    </form>
</body>
</html>
