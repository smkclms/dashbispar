<?php
// admin/youtube_delete.php
include 'db.php';
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }

if (isset($_GET['id'])) {
  $id = intval($_GET['id']);
  // (optional) fetch thumbnail path to delete file from disk
  $r = mysqli_query($conn, "SELECT thumbnail FROM youtube WHERE id=$id");
  if ($row = mysqli_fetch_assoc($r)) {
    if (!empty($row['thumbnail'])) {
      $path = __DIR__ . '/../' . $row['thumbnail'];
      if (file_exists($path)) @unlink($path);
    }
  }
  mysqli_query($conn, "DELETE FROM youtube WHERE id=$id");
}

header("Location: youtube.php");
exit;
?>
