<?php
// file: admin/generate_password.php
// Simpan di dashbispar/admin/generate_password.php
// Buka di browser: http://localhost:90/dashbispar/admin/generate_password.php

$plain = '';
$md5hash = '';
$pw_hash = '';
if (isset($_POST['plain'])) {
    $plain = trim($_POST['plain']);
    // MD5 (existing system)
    $md5hash = md5($plain);
    // password_hash (recommended, works di PHP 5.5+)
    $pw_hash = password_hash($plain, PASSWORD_DEFAULT);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Generate Password Hash - DashBispar</title>
  <style>
    body { font-family: Arial, sans-serif; padding: 20px; background: #f6f8fa; color:#222; }
    .box { max-width:600px; margin:0 auto; background:#fff; padding:20px; border-radius:8px; box-shadow:0 6px 18px rgba(0,0,0,0.06); }
    input[type=text] { width:100%; padding:10px; font-size:16px; margin-top:6px; margin-bottom:12px; border:1px solid #ccc; border-radius:6px; }
    button { background:#007c6e; color:#fff; padding:10px 14px; border:none; border-radius:6px; cursor:pointer; }
    pre { background:#f3f5f7; padding:12px; border-radius:6px; overflow:auto; }
    .note { font-size:13px; color:#666; margin-top:8px; }
  </style>
</head>
<body>
  <div class="box">
    <h2>Generate Password Hash</h2>
    <form method="post">
      <label>Masukkan password (plain):</label>
      <input type="text" name="plain" value="<?php echo htmlspecialchars($plain); ?>" required>
      <button type="submit">Generate</button>
    </form>

    <?php if ($md5hash !== ''): ?>
      <h3>Hasil</h3>
      <label>MD5 (untuk sistem lama):</label>
      <pre><?php echo $md5hash; ?></pre>

      <label>password_hash() (lebih aman):</label>
      <pre><?php echo $pw_hash; ?></pre>

      <h4>Contoh SQL update/insert (pakai MD5)</h4>
      <pre>
-- Insert user baru (MD5)
INSERT INTO users (username, password, nama)
VALUES ('admin2', '<?php echo $md5hash; ?>', 'Admin Dua');

-- Update password user (MD5)
UPDATE users SET password = '<?php echo $md5hash; ?>' WHERE username = 'admin';
      </pre>

      <h4>Contoh SQL jika ingin pakai password_hash (ubah login logic juga)</h4>
      <pre>
-- Insert (password_hash)
INSERT INTO users (username, password, nama)
VALUES ('secure_admin', '<?php echo $pw_hash; ?>', 'Secure Admin');
      </pre>

      <p class="note">
        Catatan: kalau kamu pakai <strong>password_hash</strong>, maka login-check harus diganti
        dari `md5($_POST['password']) == password_in_db` menjadi penggunaan
        <code>password_verify($_POST['password'], $row['password'])</code>.
      </p>
    <?php endif; ?>

    <p class="note">Tip: Jika masih pakai MD5, gunakan hasil MD5 di database agar login yang sekarang bekerja. Namun sangat direkomendasikan untuk migrasi ke password_hash() saat memungkinkan.</p>
  </div>
</body>
</html>
