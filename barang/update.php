<?php
// update.php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $kode = trim(mysqli_real_escape_string($koneksi, $_POST['kode']));
    $nama = trim(mysqli_real_escape_string($koneksi, $_POST['nama']));
    $harga = floatval($_POST['harga']);

    if ($kode === '' || $nama === '' || $harga < 0) {
        die("Data tidak valid. <a href='edit.php?id={$id}'>Kembali</a>");
    }

    // update dengan prepared statement
    $stmt = mysqli_prepare($koneksi, "UPDATE barang SET kode = ?, nama = ?, harga = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssdi", $kode, $nama, $harga, $id);
    $exec = mysqli_stmt_execute($stmt);

    if ($exec) {
        header("Location: index.php?msg=updated");
        exit;
    } else {
        echo "Gagal update: " . mysqli_error($koneksi) . "<br><a href='edit.php?id={$id}'>Kembali</a>";
    }
} else {
    header("Location: index.php");
    exit;
}
?>
