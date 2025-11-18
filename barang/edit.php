<?php
// edit.php
include 'config.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);
$stmt = mysqli_prepare($koneksi, "SELECT * FROM barang WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($res);

if (!$data) {
    echo "Data tidak ditemukan. <a href='index.php'>Kembali</a>";
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Barang</title>
</head>
<body>
  <h2>Edit Data Barang</h2>
  <form action="update.php" method="post">
    <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
    <label>Kode Barang:<br>
      <input type="text" name="kode" required maxlength="20" value="<?php echo htmlspecialchars($data['kode']); ?>">
    </label><br><br>

    <label>Nama Barang:<br>
      <input type="text" name="nama" required maxlength="255" value="<?php echo htmlspecialchars($data['nama']); ?>">
    </label><br><br>

    <label>Harga Barang:<br>
      <input type="number" name="harga" required step="0.01" min="0" value="<?php echo htmlspecialchars($data['harga']); ?>">
    </label><br><br>

    <button type="submit">Update</button>
    <a href="index.php">Kembali</a>
  </form>
</body>
</html>
