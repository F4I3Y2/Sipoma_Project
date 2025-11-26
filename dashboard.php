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

// Ambil statistik jumlah produk per jenis (kita akan deteksi kata kunci di komposisi untuk klasifikasi sederhana)
$stats = [
    'Obat' => 0,
    'Obat Tradisional' => 0,
    'Suplemen Kesehatan' => 0,
    'Kosmetik' => 0,
    'Pangan Olahan' => 0,
    'Obat Kuasi' => 0
];
// Kita simpan jenis pada produk sebagai deteksi sederhana: jika komposisi mengandung kata tertentu
$res = $conn->query("SELECT komposisi FROM produk WHERE status = 'approved'");
while ($r = $res->fetch_assoc()) {
    $k = strtolower($r['komposisi']);
    if (strpos($k, 'vitamin') !== false || strpos($k,'tablet')!==false) $stats['Suplemen Kesehatan']++;
    elseif (strpos($k, 'cosmetic')!==false || strpos($k,'parfum')!==false || strpos($k,'skin')!==false) $stats['Kosmetik']++;
    elseif (strpos($k, 'food')!==false || strpos($k,'gula')!==false || strpos($k,'karbo')!==false) $stats['Pangan Olahan']++;
    elseif (strpos($k, 'herbal')!==false || strpos($k,'tradisional')!==false) $stats['Obat Tradisional']++;
    else $stats['Obat']++;
}

// jumlah total teregistrasi (approved)
$totalApproved = $conn->query("SELECT COUNT(*) as c FROM produk WHERE status='approved'")->fetch_assoc()['c'];
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard - SIPOMA</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-body">
  <nav class="topbar">
    <div class="brand">SIPOMA</div>
    <div class="nav-right">
      <span><?php echo htmlspecialchars($username); ?></span>
      <a href="logout.php" class="btn small">Logout</a>
    </div>
  </nav>

  <main class="container">
    <section class="search-card">
      <h2>Cari Produk</h2>
      <form action="cari_produk.php" method="get">
        <input name="q" placeholder="Ketikkan Nama Produk / Merk / NIE / Nama Pendaftar / Komposisi" style="width:70%">
        <button class="btn" type="submit">Cari</button>
      </form>
    </section>

    <section class="stats-card">
      <h3>Jumlah Produk teregistrasi yang masih berlaku</h3>
      <div class="stats-grid">
        <div class="stat">
          <div class="num"><?php echo number_format($totalApproved); ?></div>
          <div class="label">Total Terdaftar</div>
        </div>
        <?php foreach ($stats as $k=>$v): ?>
          <div class="stat">
            <div class="num"><?php echo number_format($v); ?></div>
            <div class="label"><?php echo htmlspecialchars($k); ?></div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="actions">
        <a href="daftar_produk.php" class="btn">Daftarkan Produk</a>
        <a href="cek_produk.php" class="btn">Cek Produk</a>

        <?php if($role === 'admin'): ?>
          <a href="admin_list.php" class="btn">List Pengajuan (Admin)</a>
        <?php endif; ?>
      </div>
    </section>
  </main>

</body>
</html>
