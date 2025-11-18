<?php
// proses_simpan.php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = trim(mysqli_real_escape_string($koneksi, $_POST['kode']));
    $nama = trim(mysqli_real_escape_string($koneksi, $_POST['nama']));
    $harga = floatval($_POST['harga']);

    // sederhana: cek kosong
    if ($kode === '' || $nama === '' || $harga < 0) {
        die("Data tidak valid. <a href='insert.php'>Kembali</a>");
    }

    // gunakan prepared statement untuk aman
    $stmt = mysqli_prepare($koneksi, "INSERT INTO barang (kode, nama, harga) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssd", $kode, $nama, $harga);
    $exec = mysqli_stmt_execute($stmt);

    if ($exec) {
        header("Location: index.php?msg=created");
        exit;
    } else {
        // jika error (mis. kode duplikat)
        $err = mysqli_error($koneksi);
        echo "Gagal menyimpan: " . htmlspecialchars($err) . "<br><a href='insert.php'>Kembali</a>";
    }
} else {
    header("Location: insert.php");
    exit;
}
?>
