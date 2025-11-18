<?php
$hostname = "localhost";
$database = "dbbarang";
$username = "root";
$password = ""; // isi sesuai setup Anda

$koneksi = mysqli_connect($hostname, $username, $password, $database);

if (!$koneksi) {
    die("Koneksi Tidak Berhasil: " . mysqli_connect_error());
}
?>
