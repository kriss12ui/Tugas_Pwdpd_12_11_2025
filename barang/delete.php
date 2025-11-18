<?php
// delete.php
include 'config.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

// optional: ambil kode untuk menampilkan pesan / logging
$stmt = mysqli_prepare($koneksi, "DELETE FROM barang WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
$exec = mysqli_stmt_execute($stmt);

if ($exec) {
    header("Location: index.php?msg=deleted");
    exit;
} else {
    echo "Gagal hapus: " . mysqli_error($koneksi) . "<br><a href='index.php'>Kembali</a>";
}
?>
