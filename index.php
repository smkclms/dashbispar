<?php
// === Fungsi ambil ID kota berdasarkan nama dari API MyQuran v2 (sekali saja per hari, cache lokal) ===
function getKotaID($nama_kota) {
  $cacheDir = __DIR__ . '/cache';
  $cacheFile = $cacheDir . '/kotaid_' . strtolower($nama_kota) . '.json';

  if (!is_dir($cacheDir)) {
    mkdir($cacheDir, 0755, true);
  }

  // cek cache
  if (file_exists($cacheFile) && (time() - filemtime($cacheFile) < 86400)) {
    $cached = json_decode(file_get_contents($cacheFile), true);
    if ($cached && isset($cached['id'])) return $cached;
  }

  $nama = urlencode($nama_kota);
  $url = "https://api.myquran.com/v2/sholat/kota/cari/{$nama}";
  $ctx = stream_context_create(['http' => ['timeout' => 5]]);
  $data = @file_get_contents($url, false, $ctx);
  if ($data === false) return null;

  $json = json_decode($data, true);
  if (isset($json['data'][0])) {
    file_put_contents($cacheFile, json_encode($json['data'][0]));
    return $json['data'][0];
  }
  return null;
}

// === Fungsi ambil jadwal sholat otomatis berdasarkan kota (dengan cache dan fallback) ===
function getJadwalSholat($nama_kota) {
  $kota = getKotaID($nama_kota);
  if (!$kota) return null;

  $id_kota = $kota['id'];
  $today = date('Y/m/d');
  $cacheDir = __DIR__ . '/cache';
  $cacheFile = $cacheDir . '/jadwal_' . strtolower($nama_kota) . '_' . date('Ymd') . '.json';

  if (!is_dir($cacheDir)) {
    mkdir($cacheDir, 0755, true);
  }

  // 1️⃣ pakai cache harian kalau ada
  if (file_exists($cacheFile)) {
    $data = json_decode(file_get_contents($cacheFile), true);
    if ($data && isset($data['tanggal'])) return $data;
  }

  // 2️⃣ ambil dari API MyQuran
  $url = "https://api.myquran.com/v2/sholat/jadwal/{$id_kota}/{$today}";
  $ctx = stream_context_create(['http' => ['timeout' => 5]]);
  $data = @file_get_contents($url, false, $ctx);

  if ($data !== false) {
    $json = json_decode($data, true);
    if (isset($json['data']['jadwal'])) {
      $info = $json['data'];
      $jadwal = $info['jadwal'];
      $jadwal['lokasi'] = $info['lokasi'];
      $jadwal['daerah'] = $info['daerah'];
      file_put_contents($cacheFile, json_encode($jadwal));
      return $jadwal;
    }
  }

  // 3️⃣ fallback pakai cache lama
  $latest = glob($cacheDir . '/jadwal_' . strtolower($nama_kota) . '_*.json');
  if ($latest) {
    rsort($latest);
    $last = json_decode(file_get_contents($latest[0]), true);
    if ($last) {
      $last['warning'] = '⚠️ Data dari cache sebelumnya (API tidak merespons)';
      return $last;
    }
  }

  // 4️⃣ kalau tidak ada sama sekali
  return [
    'tanggal' => '-',
    'subuh' => '-', 'dzuhur' => '-', 'ashar' => '-', 'maghrib' => '-', 'isya' => '-',
    'lokasi' => 'Kab. Kuningan', 'daerah' => 'Jawa Barat',
    'warning' => '⚠️ Tidak dapat memuat jadwal sholat (offline)'
  ];
}

$jadwal = getJadwalSholat('Kuningan');
?>


<!-- =================== JADWAL SHOLAT =================== -->
<div class="category-header" onclick="toggleCategory(this)">
  <div class="category-title">🕌 Jadwal Sholat Kuningan</div>
  <div class="toggle-symbol">+</div> <!-- default tertutup -->
</div>

<!-- jadwal-container awalnya disembunyikan -->
<div class="container jadwal-container" style="display:none;">

    <?php if ($jadwal): ?>
      <div class="jadwal-sholat">
        <div class="jadwal-tanggal">
          <?php echo htmlspecialchars($jadwal['tanggal']); ?><br>
          <small class="jadwal-lokasi">
            📍 <?php echo htmlspecialchars($jadwal['lokasi']); ?>, <?php echo htmlspecialchars($jadwal['daerah']); ?>
          </small>
        </div>

        <div class="jadwal-grid">
          <div><b>Subuh</b><br><?php echo $jadwal['subuh']; ?></div>
          <div><b>Dzuhur</b><br><?php echo $jadwal['dzuhur']; ?></div>
          <div><b>Ashar</b><br><?php echo $jadwal['ashar']; ?></div>
          <div><b>Maghrib</b><br><?php echo $jadwal['maghrib']; ?></div>
          <div><b>Isya</b><br><?php echo $jadwal['isya']; ?></div>
        </div>
      </div>
    <?php else: ?>
      <div style="text-align:center;color:#aaa;font-size:13px;">
        Tidak dapat memuat jadwal sholat.
      </div>
    <?php endif; ?>
  </div>
</div>

<style>
  .jadwal-sholat {
    background: #fff;
    border-radius: 10px;
    padding: 15px 10px;
    text-align: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    max-width: 500px;
    margin: 10px auto;
    color: #000;
    transition: all 0.3s ease;
  }

  .jadwal-tanggal {
    font-weight: 600;
    color: #007c6e;
    margin-bottom: 6px;
    font-size: 14px;
  }

  .jadwal-lokasi {
    color: #555;
    font-size: 12px;
  }

  .jadwal-grid {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 8px;
  font-size: 13px;
  text-align: center; /* 🟢 rata tengah default */
}

body.dark .jadwal-sholat {
  background: #2b2b2b !important;
  color: #fff !important;
}
body.dark .jadwal-tanggal { color: #00d2a0 !important; }
body.dark .jadwal-lokasi { color: #aaa !important; }
body.dark .jadwal-sholat b { color: #00d2a0 !important; }

@media (max-width: 780px) {
  .jadwal-grid {
    grid-template-columns: repeat(6, 1fr); /* 🔹 ubah ke 3 kolom agar muat di mobile */
    font-size: 12px;
    text-align: center; /* 🔹 tegaskan lagi center di mobile */
  align-items: center;
  }

  .jadwal-grid div {
    text-align: center; /* 🔹 pastikan tiap cell juga center */
    align-items: center; 
  }

  .jadwal-tanggal {
    font-size: 13px;
  }
}

</style>


<?php
// ==========================================
// DashBispar - Public Dashboard (v10 final)
// ==========================================
$host = "localhost";
$user = "root";
$pass = "";
$db   = "dashbispar";
$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) { die("Koneksi gagal: " . mysqli_connect_error()); }

$sql = "SELECT * FROM apps ORDER BY kategori, nama";
$result = mysqli_query($conn, $sql);

$categories = array();
while ($row = mysqli_fetch_assoc($result)) {
  $categories[$row['kategori']][] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DashBispar</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      background: #f7f8fa;
      color: #333;
      transition: background 0.3s, color 0.3s;
    }

    header {
  background: linear-gradient(135deg, #00a884, #007c6e);
  color: #fff;
  text-align: left;
  padding: 20px 0;
  font-size: 2.1em;
  font-weight: 800;
  box-shadow: 0 2px 6px rgba(59, 18, 222, 0.1);
  /* 🌟 Tambahan agar navbar selalu di atas */
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  z-index: 999; /* pastikan di atas semua elemen lain */
}

/* Beri jarak agar konten tidak ketimpa header */
body {
  font-family: 'Poppins', sans-serif;
  margin: 0;
  background: #f7f8fa;
  color: #333;
  transition: background 0.3s, color 0.3s;
  padding-top: 80px; /* ⬅️ tambahkan jarak setinggi header */
}


    /* 🌙 Tombol dark mode */
    .toggle-btn {
      position: absolute;
      right: 20px;
      top: 20px;
      background: rgba(255,255,255,0.2);
      border: none;
      color: white;
      font-size: 14px;
      padding: 8px 14px;
      border-radius: 20px;
      cursor: pointer;
      transition: background 0.2s;
    }
    .toggle-btn:hover { background: rgba(255,255,255,0.4); }

    .search-box {
      text-align: center;
      margin: 15px 0;
    }

    .search-box input {
      width: 80%;
      max-width: 400px;
      padding: 10px 15px;
      border: 1px solid #ccc;
      border-radius: 25px;
      font-size: 15px;
      outline: none;
      box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .category {
      max-width: 1000px;
      margin: 10px auto 30px auto;
      padding: 0 20px;
    }

    .category-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      cursor: pointer;
      background: #e9f8f3;
      border-radius: 8px;
      padding: 10px 15px;
      transition: all 0.2s;
    }

    .category-header:hover { background: #d7f3ea; }

    .category-title {
      font-weight: 600;
      font-size: 1.2em;
      color: #007c6e;
    }

    .toggle-symbol {
      font-size: 1.3em;
      font-weight: bold;
      color: #007c6e;
      user-select: none;
    }

    .container {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
      gap: 20px;
      padding: 15px 0;
      display: grid; /* default terbuka */
    }

    .app {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
      text-align: center;
      padding: 15px;
      transition: all 0.2s ease-in-out;
      cursor: pointer;
    }

    .app:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 14px rgba(0,0,0,0.1);
    }

    .app img {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 15px;
      margin-bottom: 10px;
    }

    .app-name {
      font-size: 12px;
      font-weight: 300;
      color: #333;
    }

    /* 📱 Mobile: 4 ikon per baris */
    /* === KHUSUS MOBILE (≤768px) === */
@media (max-width: 768px) {

  /* Grid kategori */
  .container {
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
    padding: 10px;
    justify-items: center;     /* ✅ item di tengah grid */
    align-items: center;       /* ✅ vertikal sejajar */
  }

  /* Kartu aplikasi */
  .app {
    width: 100%;               /* biar seragam di tiap kolom */
    max-width: 80px;           /* ✅ konsisten lebar */
    height: 100px;             /* ✅ tinggi tetap */
    display: flex;
    flex-direction: column;
    justify-content: center;   /* isi di tengah vertikal */
    align-items: center;       /* isi di tengah horizontal */
    text-align: center;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    transition: all 0.2s ease-in-out;
    box-sizing: border-box;
  }

  /* Icon aplikasi */
  .app img {
    width: 45px;
    height: 45px;
    object-fit: contain;
    border-radius: 8px;
    margin-bottom: 6px;
  }

  /* Nama aplikasi */
  .app-name {
    font-size: 11.5px;
    font-weight: 500;
    color: #333;
    text-align: center;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 80px; /* biar teks gak keluar kotak */
    line-height: 1.2em;
  }
  /* Dark mode versi mobile */


    /* 🌙 Dark Mode */
    body.dark { background: #1f1f1f; color: #e0e0e0; }
    body.dark header { background: linear-gradient(135deg, #005f4f, #00463b); }
    body.dark .category-header { background: #2b2b2b; color: #eee; }
    body.dark .app { background: #2b2b2b; box-shadow: 0 4px 10px rgba(0,0,0,0.4); }
    body.dark .app-name { color: #eee; }
    body.dark .toggle-symbol { color: #00d2a0; }



    /* CSSFooter */
    /* === FOOTER === */
.footer {
  background: #00a884;
  color: #fff;
  text-align: center;
  padding: 15px 10px;
  font-size: 14px;
  font-weight: 400;
  margin-top: 40px;
  border-top-left-radius: 10px;
  border-top-right-radius: 10px;
  box-shadow: 0 -3px 8px rgba(0, 0, 0, 0.1);
}

.footer-content p {
  margin: 0;
  letter-spacing: 0.3px;
}

.footer strong {
  color: #fff;
  font-weight: 600;
}

/* === Dark mode versi footer === */
body.dark .footer {
  background: #004e40;
  color: #e0e0e0;
}

body.dark .footer strong {
  color: #00d2a0;
}

/* === Responsif === */
@media (max-width: 600px) {
  .footer {
    font-size: 13px;
    padding: 12px 8px;
  }
}

  </style>
</head>
<body>

  <header>
    Dash-BisPar
    <button class="toggle-btn" onclick="toggleMode()">🌙 Mode</button>
  </header>

  <div class="search-box">
    <input type="text" id="searchInput" placeholder="Cari aplikasi..." onkeyup="filterApps()">
  </div>

  <div id="categoryContainer">
    <?php foreach ($categories as $kategori => $apps): ?>
      <div class="category">
        <div class="category-header" onclick="toggleCategory(this)">
          <div class="category-title"><?php echo htmlspecialchars($kategori); ?></div>
          <div class="toggle-symbol">–</div>
        </div>
        <div class="container">
          <?php foreach ($apps as $a): ?>
            <div class="app" onclick="window.open('<?php echo htmlspecialchars($a['url']); ?>', '_blank')">
              <img src="<?php echo htmlspecialchars($a['icon']); ?>" alt="<?php echo htmlspecialchars($a['nama']); ?>">
              <div class="app-name"><?php echo htmlspecialchars($a['nama']); ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <script>
    // 🌙 Toggle Dark Mode
    function toggleMode() {
      var body = document.body;
      body.classList.toggle('dark');
      localStorage.setItem('darkMode', body.classList.contains('dark') ? 'true' : 'false');
    }

    // Load dark mode preference
    window.onload = function() {
      if (localStorage.getItem('darkMode') === 'true') {
        document.body.classList.add('dark');
      }
    };

    // ➕/➖ Toggle kategori
    function toggleCategory(header) {
      var container = header.nextElementSibling;
      var symbol = header.querySelector('.toggle-symbol');
      if (container.style.display === "none") {
        container.style.display = "grid";
        symbol.textContent = "–";
      } else {
        container.style.display = "none";
        symbol.textContent = "+";
      }
    }

    // 🔍 Filter aplikasi
    function filterApps() {
      var input = document.getElementById('searchInput');
      var filter = input.value.toLowerCase();
      var categories = document.getElementsByClassName('category');
      for (var c = 0; c < categories.length; c++) {
        var apps = categories[c].getElementsByClassName('app');
        var matchCount = 0;
        for (var i = 0; i < apps.length; i++) {
          var name = apps[i].getElementsByClassName('app-name')[0];
          if (name.innerHTML.toLowerCase().indexOf(filter) > -1) {
            apps[i].style.display = '';
            matchCount++;
          } else {
            apps[i].style.display = 'none';
          }
        }
        categories[c].style.display = (matchCount > 0 || filter === '') ? '' : 'none';
      }
    }
  </script>
<?php
// ambil data youtube aktif
$yt_sql = "SELECT * FROM youtube WHERE active=1 ORDER BY order_index ASC, id DESC";
$yt_res = mysqli_query($conn, $yt_sql);
$youtube_items = array();
while ($y = mysqli_fetch_assoc($yt_res)) $youtube_items[] = $y;
?>
<?php if (count($youtube_items) > 0): ?>
  <div style="max-width:1000px;margin:40px auto;padding:0 20px;">
    <h3 style="color:#007c6e;margin-bottom:12px;">🎥 Video YouTube</h3>

    <div class="yt-slider" id="ytSlider"
         style="position:relative;overflow:hidden;border-radius:10px;background:transparent;">

      <div class="yt-track"
           style="display:flex;transition:transform .6s ease;">
        <?php foreach ($youtube_items as $it): ?>
          <div class="yt-item"
               style="flex:0 0 20%;padding:8px;box-sizing:border-box;text-align:center;">
            <div style="background:#fff;border-radius:10px;padding:10px;box-shadow:0 4px 10px rgba(0,0,0,0.05);">
              <div style="width:100%;aspect-ratio:16/9;overflow:hidden;border-radius:8px;">
                <img src="<?php echo htmlspecialchars($it['thumbnail']); ?>"
                     alt="<?php echo htmlspecialchars($it['title']); ?>"
                     style="width:100%;height:100%;object-fit:cover;">
              </div>
              <div style="padding:6px 4px 10px;">
                <div style="font-weight:600;font-size:14px;color:#333;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                  <?php echo htmlspecialchars($it['title']); ?>
                </div>
                <a href="<?php echo htmlspecialchars($it['url']); ?>"
                   target="_blank"
                   style="display:inline-block;margin-top:4px;font-size:13px;color:#00a884;text-decoration:none;">
                   Lihat di Youtube →</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- controls -->
      <button id="prevYt"
        style="position:absolute;left:8px;top:50%;transform:translateY(-50%);
        background:rgba(0,0,0,0.4);color:#fff;border:none;padding:8px;border-radius:50%;cursor:pointer;">‹</button>
      <button id="nextYt"
        style="position:absolute;right:8px;top:50%;transform:translateY(-50%);
        background:rgba(0,0,0,0.4);color:#fff;border:none;padding:8px;border-radius:50%;cursor:pointer;">›</button>
    </div>
  </div>

  <style>
    @media (max-width: 900px) {
      .yt-item { flex: 0 0 33.33% !important; }
    }
    @media (max-width: 600px) {
      .yt-item { flex: 0 0 50% !important; }
    }
    @media (max-width: 420px) {
      .yt-item { flex: 0 0 100% !important; }
    }
  </style>

  <script>
    (function(){
      var slider = document.getElementById('ytSlider');
      if (!slider) return;
      var track = slider.querySelector('.yt-track');
      var items = slider.querySelectorAll('.yt-item');
      var total = items.length;
      var index = 0;
      var prev = document.getElementById('prevYt');
      var next = document.getElementById('nextYt');

      // jumlah slide terlihat (default 5)
      function getVisible() {
        var w = window.innerWidth;
        if (w < 420) return 1;
        if (w < 600) return 2;
        if (w < 900) return 3;
        return 5;
      }

      function show(i){
        var visible = getVisible();
        if (i < 0) i = Math.ceil(total/visible) - 1;
        if (i >= Math.ceil(total/visible)) i = 0;
        index = i;
        var width = slider.clientWidth;
        var move = (width / visible) * visible * index;
        track.style.transform = 'translateX(' + (-move) + 'px)';
      }

      window.addEventListener('resize', function(){ show(index); });

      prev.addEventListener('click', function(){ show(index - 1); });
      next.addEventListener('click', function(){ show(index + 1); });

      var autoplay = setInterval(function(){ show(index + 1); }, 6000);
      slider.addEventListener('mouseenter', function(){ clearInterval(autoplay); });
      slider.addEventListener('mouseleave', function(){ autoplay = setInterval(function(){ show(index + 1); }, 6000); });

      show(0);
    })();
  </script>
<?php endif; ?>
<footer class="footer">
  <div class="footer-content">
    <p>Created by <strong>Muhamad Nazmudin</strong></p>
  </div>
</footer>

</body>
</html>
