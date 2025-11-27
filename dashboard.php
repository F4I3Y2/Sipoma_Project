<?php
session_start();
require 'koneksi.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?need=1");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$role = $_SESSION['role'];

// Logic Statistik
$stats = [ 'Obat' => 0, 'Obat Tradisional' => 0, 'Suplemen Kesehatan' => 0, 'Kosmetik' => 0, 'Pangan Olahan' => 0, 'Obat Kuasi' => 0 ];
$res = $conn->query("SELECT jenis_produk, COUNT(*) AS total FROM produk WHERE status = 'approved' AND jenis_produk IS NOT NULL GROUP BY jenis_produk");
while ($r = $res->fetch_assoc()) {
    $jenis = htmlspecialchars($r['jenis_produk']);
    if (array_key_exists($jenis, $stats)) { $stats[$jenis] = intval($r['total']); }
}
$totalApproved = $conn->query("SELECT COUNT(*) as c FROM produk WHERE status='approved'")->fetch_assoc()['c'];
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard - SIPOMA</title>
  <link rel="stylesheet" href="style.css">
  <style>
      html { scroll-behavior: smooth; }
  </style>
</head>
<body class="dashboard-body">

  <nav class="topbar">
    <div class="nav-left-group">
        <div class="brand">SIPOMA</div>
        <div class="nav-center">
            <a href="dashboard.php">Beranda</a>
            <a href="#info-kontak">Informasi</a>
            <a href="#info-kontak">Kontak</a>
        </div>
    </div>

    <div class="nav-right">
      <span>Halo, <?php echo htmlspecialchars($username); ?></span>
      <?php if ($role == 'admin'): ?>
        <a href="admin_list.php" class="btn small btn-primary">Admin Panel</a>
      <?php endif; ?>
      <a href="logout.php" class="btn small danger">Logout</a>
    </div>
  </nav>

  <main class="container">
    
    <section class="search-card">
      <h2>Cari Produk</h2>
      <form action="cari_produk.php" method="get" style="display:flex; gap:10px; align-items:center;">
        <input name="q" placeholder="Ketikkan Nama Produk / Perusahaan / NIE / Komposisi..." style="margin:0;">
        <button class="btn-primary" type="submit">Cari</button>
      </form>
    </section>

    <section class="stats-card">
      <h3>Jumlah Produk Teregistrasi</h3>
      <div class="stats-grid">
        <div class="stat" style="cursor:default;">
          <div class="num"><?php echo number_format($totalApproved); ?></div>
          <div class="label">Total Terdaftar</div>
        </div>
        <?php foreach ($stats as $k=>$v): $jenis_encoded = urlencode($k); ?>
          <a href="cari_produk.php?jenis=<?php echo $jenis_encoded; ?>" class="stat">
            <div class="num"><?php echo number_format($v); ?></div>
            <div class="label"><?php echo htmlspecialchars($k); ?></div>
          </a>
        <?php endforeach; ?>
      </div>
      
      <div style="margin-top:25px; display:flex; gap:15px;">
        <a href="daftar_produk.php" class="btn-primary" style="background:transparent; border:1px solid #fff;">Daftarkan Produk</a>
        <a href="cek_produk.php" class="btn-primary" style="background:transparent; border:1px solid #fff;">Cek Produk</a>
      </div>
    </section>

    <section id="info-kontak" class="info-card">
        <h2>Informasi & Kontak</h2>
        <p style="color:var(--text-muted); margin-bottom:15px;">
            SIPOMA adalah sistem informasi terpadu untuk pengecekan dan pendaftaran produk obat dan makanan.
            Hubungi kami di: <strong>support@sipoma.id</strong> atau Telepon: <strong>(021) 555-0199</strong>.
        </p>

        <div class="carousel-container">
            <div class="carousel-slide">
                <img src="slide1.jpg" alt="Informasi 1">
                <img src="slide2.jpg" alt="Informasi 2">
                <img src="slide3.jpg" alt="Informasi 3">
            </div>
        </div>
    </section>
    
  </main>
</body>
</html>