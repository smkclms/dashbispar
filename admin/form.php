<?php
include 'db.php';
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$data = array('nama'=>'', 'kategori'=>'', 'url'=>'', 'icon'=>'');

if ($id > 0) {
  $res = mysqli_query($conn, "SELECT * FROM apps WHERE id=$id");
  $data = mysqli_fetch_assoc($res);
}

// Kategori tetap
$kategori_list = array('Guru', 'Siswa', 'Umum');

// Simpan data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = mysqli_real_escape_string($conn, $_POST['nama']);
  $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
  $url = mysqli_real_escape_string($conn, $_POST['url']);

  $icon_path = $data['icon'];
  if (!empty($_FILES['icon']['name'])) {
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
    $filename = time() . "_" . basename($_FILES['icon']['name']);
    $target_file = $target_dir . $filename;
    move_uploaded_file($_FILES['icon']['tmp_name'], $target_file);
    $icon_path = "admin/" . $target_file;
  }

  if ($id > 0) {
    $sql = "UPDATE apps SET nama='$nama', kategori='$kategori', url='$url', icon='$icon_path' WHERE id=$id";
  } else {
    $sql = "INSERT INTO apps (nama, kategori, url, icon) VALUES ('$nama', '$kategori', '$url', '$icon_path')";
  }
  mysqli_query($conn, $sql);
  header("Location: index.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?php echo $id ? 'Edit' : 'Tambah'; ?> Aplikasi</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body { font-family: 'Poppins', sans-serif; background: #f5f6f8; margin: 0; }
    header { background: #007c6e; color: #fff; padding: 15px; text-align: center; }
    .container { max-width: 600px; background: #fff; margin: 30px auto; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    input[type=text], input[type=file], select { width: 100%; padding: 10px; margin: 8px 0; border-radius: 5px; border: 1px solid #ccc; font-size: 14px; }
    label { font-weight: bold; }
    button { background: #00a884; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; margin-top: 10px; }
    button:hover { background: #007c6e; }
    img { max-width: 100px; margin-top: 10px; border-radius: 8px; }
    a.back { text-decoration: none; color: #007c6e; font-size: 14px; }
  </style>
</head>
<body>

<header><?php echo $id ? 'Edit Aplikasi' : 'Tambah Aplikasi'; ?></header>

<div class="container">
  <form method="post" enctype="multipart/form-data">
    <label>Nama Aplikasi</label>
    <input type="text" name="nama" value="<?php echo htmlspecialchars($data['nama']); ?>" required>

    <label>Kategori</label>
    <select name="kategori" required>
      <option value="">-- Pilih Kategori --</option>
      <?php foreach ($kategori_list as $k): ?>
        <option value="<?php echo $k; ?>" <?php echo ($data['kategori']==$k?'selected':''); ?>><?php echo $k; ?></option>
      <?php endforeach; ?>
    </select>

    <label>URL</label>
    <input type="text" name="url" value="<?php echo htmlspecialchars($data['url']); ?>" required>

    <label>Upload Icon</label>
    <input type="file" name="icon" accept="image/*">
    <?php if ($data['icon']): ?>
      <img src="../<?php echo htmlspecialchars($data['icon']); ?>" alt="Icon">
    <?php endif; ?>

    <button type="submit">Simpan</button>
    <br><br>
    <a href="index.php" class="back">← Kembali</a>
  </form>
</div>

</body>
</html>
