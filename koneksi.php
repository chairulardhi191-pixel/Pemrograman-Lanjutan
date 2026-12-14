<?php
//koneksi ke database mysql db_kampus2025
$host = "localhost";
$user = "root";
$password = "";
$database = "db_kampus2025";
$connect = mysqli_connect($host, $user, $password, $database);
if ($connect) {
    echo "Connection Berhasil!";
}else {
    echo "CONNECTION ERROR";
}

?>