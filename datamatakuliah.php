<?php
include 'koneksi.php';

// Proses Hapus Data
if (isset($_GET['hapus'])) {
    $kode = mysqli_real_escape_string($connect, $_GET['hapus']);
    $query_hapus = "DELETE FROM tb_matakuliah WHERE kode_mk = '$kode'";
    
    if (mysqli_query($connect, $query_hapus)) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='datamatakuliah.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mata Kuliah</title>
</head>
<body>
    <h3>Data Mata Kuliah</h3>
    <a href="inputmatakuliah.php">+ Tambah Data Mata Kuliah</a>
    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Mata Kuliah</th>
                <th>Nama Mata Kuliah</th>
                <th>SKS Teori</th>
                <th>SKS Praktikum</th>
                <th>Total SKS</th>
                <th>Semester</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $result = mysqli_query($connect, "SELECT * FROM tb_matakuliah ORDER BY semester ASC, kode_mk ASC");
            
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
            ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['kode_mk']); ?></td>
                    <td><?= htmlspecialchars($row['nama_mk']); ?></td>
                    <td><?= htmlspecialchars($row['sks_teori']); ?></td>
                    <td><?= htmlspecialchars($row['sks_praktikum']); ?></td>
                    <td><?= htmlspecialchars($row['total_sks']); ?></td>
                    <td><?= htmlspecialchars($row['semester']); ?></td>
                    <td>
                        <a href="editmatakuliah.php?kode=<?= urlencode($row['kode_mk']); ?>">Edit</a> | 
                        <a href="datamatakuliah.php?hapus=<?= urlencode($row['kode_mk']); ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                    </td>
                </tr>
            <?php 
                }
            } else {
                echo "<tr><td colspan='8' align='center'>Belum ada data mata kuliah.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>
