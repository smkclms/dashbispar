<?php
include 'db.php';
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}
$result = mysqli_query($conn, "SELECT * FROM apps ORDER BY kategori, nama");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Admin | DashBispar</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      border-radius: 10px;
      overflow: hidden;
    }
    th, td {
      padding: 10px;
      border-bottom: 1px solid #ddd;
      text-align: left;
    }
    th {
      background: #00a884;
      color: #fff;
    }
    a.button {
      background: #00a884;
      color: #fff;
      padding: 6px 10px;
      border-radius: 5px;
      text-decoration: none;
      font-size: 13px;
    }
    a.button:hover { background: #007c6e; }
  </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
  <h2>📱 Daftar Aplikasi</h2>
  <div style="text-align:right; margin-bottom:10px;">
    <a href="form.php" class="button">+ Tambah Aplikasi</a>
  </div>

  <table>
    <tr>
      <th>#</th>
      <th>Nama</th>
      <th>Kategori</th>
      <th>Icon</th>
      <th>URL</th>
      <th>Aksi</th>
    </tr>
    <?php if (mysqli_num_rows($result) > 0): $no = 1; ?>
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td><?php echo $no++; ?></td>
          <td><?php echo htmlspecialchars($row['nama']); ?></td>
          <td><?php echo htmlspecialchars($row['kategori']); ?></td>
          <td><img src="../<?php echo htmlspecialchars($row['icon']); ?>" width="40"></td>
          <td><a href="<?php echo htmlspecialchars($row['url']); ?>" target="_blank">Buka</a></td>
          <td>
            <a href="form.php?id=<?php echo $row['id']; ?>" class="button">Edit</a>
            <a href="delete.php?id=<?php echo $row['id']; ?>" class="button" style="background:#e74c3c;" onclick="return confirm('Yakin hapus?')">Hapus</a>
          </td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="6" align="center">Belum ada data aplikasi.</td></tr>
    <?php endif; ?>
  </table>
</div>

</body>
</html>
