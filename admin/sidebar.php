<?php
// sidebar.php
if (!isset($_SESSION)) session_start();
$current = basename($_SERVER['PHP_SELF']); // ambil nama file aktif
?>
<style>
  .sidebar {
    width: 220px;
    height: 100vh;
    background: #007c6e;
    color: #fff;
    position: fixed;
    top: 0;
    left: 0;
    padding-top: 20px;
    display: flex;
    flex-direction: column;
    font-family: 'Poppins', sans-serif;
  }

  .sidebar h2 {
    text-align: center;
    margin: 0;
    padding: 10px 0;
    font-size: 18px;
    letter-spacing: 0.5px;
  }

  .sidebar a {
    display: block;
    padding: 12px 20px;
    color: #fff;
    text-decoration: none;
    transition: background 0.2s;
    font-size: 14px;
  }

  .sidebar a:hover,
  .sidebar a.active {
    background: #00a884;
  }

  .sidebar .logout {
    margin-top: auto;
    background: #e74c3c;
    text-align: center;
  }

  .main-content {
    margin-left: 220px;
    padding: 20px;
    background: #f5f6f8;
    min-height: 100vh;
  }

  @media (max-width: 768px) {
    .sidebar {
      width: 100%;
      height: auto;
      position: relative;
      flex-direction: row;
      overflow-x: auto;
    }
    .main-content { margin-left: 0; padding: 10px; }
    .sidebar a { flex: 1; text-align: center; padding: 10px 5px; font-size: 13px; }
  }
</style>

<div class="sidebar">
  <h2>📊 DashBispar</h2>
  <a href="index.php" class="<?php echo ($current=='index.php' || $current=='form.php')?'active':''; ?>">📱 Aplikasi</a>
  <a href="youtube.php" class="<?php echo ($current=='youtube.php' || $current=='youtube_form.php')?'active':''; ?>">🎥 YouTube</a>
  <a href="logout.php" class="logout">🚪 Logout</a>
</div>
