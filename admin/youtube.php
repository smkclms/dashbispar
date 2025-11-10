<?php
// admin/youtube.php
include 'db.php';
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }

$res = mysqli_query($conn, "SELECT * FROM youtube ORDER BY order_index ASC, id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include 'sidebar.php'; ?>
  <meta charset="utf-8">
  <title>Admin YouTube | DashBispar</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <style>
    body{font-family:Poppins, sans-serif; background:#f5f6f8; margin:0}
    header{background:#007c6e;color:#fff;padding:12px;display:flex;justify-content:space-between;align-items:center}
    .container{max-width:1000px;margin:20px auto;background:#fff;padding:20px;border-radius:8px}
    table{width:100%;border-collapse:collapse}
    th,td{padding:8px;border-bottom:1px solid #eee;text-align:left}
    th{background:#00a884;color:#fff}
    a.button{background:#00a884;color:#fff;padding:6px 10px;border-radius:5px;text-decoration:none}
    img.thumb{width:80px;border-radius:6px}
  </style>
</head>
<body>
  <header>
    <div><strong>Admin - YouTube</strong></div>
    <div>
      <a href="index.php" style="color:#fff;text-decoration:none;margin-right:10px">Admin Home</a>
      <a href="logout.php" style="color:#fff;text-decoration:none">Logout</a>
    </div>
  </header>

  <div class="container">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
      <h3>Daftar YouTube Slides</h3>
      <a href="youtube_form.php" class="button">+ Tambah Slide</a>
    </div>

    <table>
      <tr>
        <th>#</th><th>Title</th><th>Thumbnail</th><th>URL</th><th>Order</th><th>Active</th><th>Aksi</th>
      </tr>
      <?php if (mysqli_num_rows($res) > 0): $no=1; while ($r = mysqli_fetch_assoc($res)): ?>
        <tr>
          <td><?php echo $no++; ?></td>
          <td><?php echo htmlspecialchars($r['title']); ?></td>
          <td><?php if ($r['thumbnail']): ?><img src="../<?php echo htmlspecialchars($r['thumbnail']); ?>" class="thumb"><?php endif;?></td>
          <td><a href="<?php echo htmlspecialchars($r['url']); ?>" target="_blank">Buka</a></td>
          <td><?php echo intval($r['order_index']); ?></td>
          <td><?php echo $r['active'] ? 'Ya' : 'Tidak'; ?></td>
          <td>
            <a href="youtube_form.php?id=<?php echo $r['id']; ?>" class="button">Edit</a>
            <a href="youtube_delete.php?id=<?php echo $r['id']; ?>" onclick="return confirm('Yakin hapus?')" style="background:#e74c3c;padding:6px 10px;color:#fff;text-decoration:none;border-radius:5px">Hapus</a>
          </td>
        </tr>
      <?php endwhile; else: ?>
        <tr><td colspan="7" align="center">Belum ada data.</td></tr>
      <?php endif; ?>
    </table>
  </div>
</body>
</html>
