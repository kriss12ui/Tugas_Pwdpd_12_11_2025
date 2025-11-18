<?php
// insert.php
include 'config.php';
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Tambah Barang</title>
</head>
<body>
  <h2>Tambah Data Barang</h2>
  <form action="proses_simpan.php" method="post">
    <label>Kode Barang:<br>
      <input type="text" name="kode" required maxlength="20">
    </label><br><br>

    <label>Nama Barang:<br>
      <input type="text" name="nama" required maxlength="255">
    </label><br><br>

    <label>Harga Barang:<br>
      <input type="number" name="harga" required step="0.01" min="0">
    </label><br><br>

    <button type="submit">Simpan</button>
    <a href="index.php">Kembali</a>
  </form>
</body>
</html>
