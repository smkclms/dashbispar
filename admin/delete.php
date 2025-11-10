<?php
include 'db.php';
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

if (isset($_GET['id'])) {
  $id = intval($_GET['id']);
  mysqli_query($conn, "DELETE FROM apps WHERE id=$id");
}
header("Location: index.php");
exit;
?>
