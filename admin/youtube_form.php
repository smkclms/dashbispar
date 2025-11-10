<?php
include 'db.php';
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$data = array('title'=>'','url'=>'','thumbnail'=>'','order_index'=>0,'active'=>1);

if ($id > 0) {
  $q = mysqli_query($conn, "SELECT * FROM youtube WHERE id=$id LIMIT 1");
  $data = mysqli_fetch_assoc($q);
}

// ambil ID YouTube dari URL
function extract_youtube_id($url) {
  if (preg_match('/(?:youtube\.com\/.*v=|youtu\.be\/)([A-Za-z0-9_-]+)/', $url, $matches)) {
    return $matches[1];
  }
  return '';
}

// simpan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = mysqli_real_escape_string($conn, $_POST['title']);
  $url = mysqli_real_escape_string($conn, $_POST['url']);
  $order_index = intval($_POST['order_index']);
  $active = isset($_POST['active']) ? 1 : 0;

  // 🔥 Ambil thumbnail otomatis
  $youtube_id = extract_youtube_id($url);
  $thumbnail_path = '';
  if ($youtube_id != '') {
    $thumbnail_path = 'https://img.youtube.com/vi/'.$youtube_id.'/maxresdefault.jpg';
  }

  if ($id > 0) {
    $sql = "UPDATE youtube SET title='$title', url='$url', thumbnail='$thumbnail_path', order_index=$order_index, active=$active WHERE id=$id";
  } else {
    $sql = "INSERT INTO youtube (title,url,thumbnail,order_index,active) VALUES ('$title','$url','$thumbnail_path',$order_index,$active)";
  }
  mysqli_query($conn, $sql);
  header("Location: youtube.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title><?php echo $id ? 'Edit' : 'Tambah'; ?> Slide YouTube</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <style>
    body{font-family:Poppins,sans-serif;background:#f5f6f8;margin:0}
    header{background:#007c6e;color:#fff;padding:12px}
    .container{max-width:700px;margin:20px auto;background:#fff;padding:18px;border-radius:8px}
    input[type=text], input[type=number] {width:100%;padding:10px;margin:8px 0;border:1px solid #ccc;border-radius:6px}
    label{font-weight:600}
    button{background:#00a884;color:#fff;padding:10px 14px;border:none;border-radius:6px;cursor:pointer}
    img.thumb{max-width:250px;border-radius:6px;margin-top:8px}
  </style>
</head>
<body>
  <header><?php echo $id ? 'Edit' : 'Tambah'; ?> Slide YouTube</header>
  <div class="container">
    <form method="post">
      <label>Judul</label>
      <input type="text" name="title" value="<?php echo htmlspecialchars($data['title']); ?>" required>

      <label>URL (YouTube link)</label>
      <input type="text" name="url" id="youtubeUrl" value="<?php echo htmlspecialchars($data['url']); ?>" placeholder="https://www.youtube.com/watch?v=..." required oninput="previewThumbnail()">

      <label>Urutan (angka kecil tampil lebih dulu)</label>
      <input type="number" name="order_index" value="<?php echo intval($data['order_index']); ?>" required>

      <label><input type="checkbox" name="active" <?php echo $data['active'] ? 'checked' : ''; ?>> Aktif</label>

      <div id="thumbPreview" style="margin-top:10px">
        <?php if ($data['thumbnail']): ?>
          <img src="<?php echo htmlspecialchars($data['thumbnail']); ?>" class="thumb">
        <?php endif; ?>
      </div>

      <div style="margin-top:10px">
        <button type="submit">Simpan</button>
        <a href="youtube.php" style="margin-left:10px;color:#007c6e;text-decoration:none">← Kembali</a>
      </div>
    </form>
  </div>

  <script>
    // Auto preview thumbnail ketika input URL
    function previewThumbnail() {
      var url = document.getElementById('youtubeUrl').value;
      var match = url.match(/(?:youtube\.com.*v=|youtu\.be\/)([A-Za-z0-9_-]+)/);
      var thumbDiv = document.getElementById('thumbPreview');
      if (match && match[1]) {
        var vid = match[1];
        var img = "https://img.youtube.com/vi/" + vid + "/maxresdefault.jpg";
        thumbDiv.innerHTML = '<img src="' + img + '" class="thumb">';
      } else {
        thumbDiv.innerHTML = '';
      }
    }
  </script>
</body>
</html>
