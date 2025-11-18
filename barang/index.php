<?php
// index.php
include 'config.php';

// pencarian sederhana via ?q=...
$q = '';
if (isset($_GET['q'])) $q = trim($_GET['q']);

$sql = "SELECT * FROM barang";
$params = [];
if ($q !== '') {
    $q_like = "%{$q}%";
    $sql .= " WHERE kode LIKE ? OR nama LIKE ?";
}

$sql .= " ORDER BY id ASC";
$stmt = mysqli_prepare($koneksi, $sql);
if ($q !== '') {
    mysqli_stmt_bind_param($stmt, "ss", $q_like, $q_like);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Daftar Barang</title>
  <script>
    function confirmDelete(kode, id) {
      if (confirm('Hapus barang ' + kode + ' ?')) {
        window.location = 'delete.php?id=' + id;
      }
    }
  </script>
</head>
<body>
  <h2>Data Barang</h2>

  <form method="get" action="index.php">
    <input type="search" name="q" placeholder="Cari kode atau nama..." value="<?php echo htmlspecialchars($q); ?>">
    <button type="submit">Cari</button>
    <a href="index.php">Reset</a>
  </form>

  <p><a href="insert.php">+ Add Barang</a></p>

  <?php if (isset($_GET['msg']) && $_GET['msg']=='created') echo '<p style="color:green">Data berhasil disimpan.</p>'; ?>
  <?php if (isset($_GET['msg']) && $_GET['msg']=='updated') echo '<p style="color:green">Data berhasil diupdate.</p>'; ?>
  <?php if (isset($_GET['msg']) && $_GET['msg']=='deleted') echo '<p style="color:green">Data berhasil dihapus.</p>'; ?>

  <table border="1" cellpadding="6" cellspacing="0">
    <tr>
      <th>No</th>
      <th>Kode</th>
      <th>Nama</th>
      <th>Harga</th>
      <th>Aksi</th>
    </tr>
    <?php
    $no = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td align='center'>". $no++ ."</td>";
        echo "<td>". htmlspecialchars($row['kode']) ."</td>";
        echo "<td>". htmlspecialchars($row['nama']) ."</td>";
        echo "<td align='right'>Rp ". number_format($row['harga'], 2, ',', '.') ."</td>";
        echo "<td>";
        echo "<a href='edit.php?id=". $row['id'] ."'>Edit</a> | ";
        echo "<a href=\"javascript:confirmDelete('".htmlspecialchars($row['kode'])."', ". $row['id'] .")\">Delete</a>";
        echo "</td>";
        echo "</tr>";
    }
    ?>
  </table>
</body>
</html>
