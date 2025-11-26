<?php
session_start();
require 'koneksi.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?need=1");
    exit;
}

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $nama_produk = trim($_POST['nama_produk']);
    $merk = trim($_POST['merk']);
    $nie = trim($_POST['nie']);
    $pendaftar = trim($_POST['pendaftar'] ?? '');
    $komposisi = trim($_POST['komposisi']);

    if (!$nama_produk) $msg = "Nama produk wajib diisi.";
    else {
        $ins = $conn->prepare("INSERT INTO produk (user_id, nama_produk, merk, nie, pendaftar, komposisi) VALUES (?,?,?,?,?,?)");
        $ins->bind_param("isssss", $user_id, $nama_produk, $merk, $nie, $pendaftar, $komposisi);

        if ($ins->execute()) {
            $msg = "Produk berhasil didaftarkan dan statusnya 'pending'. Admin akan meninjau.";
        } else {
            $msg = "Gagal mendaftarkan produk.";
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Daftarkan Produk - SIPOMA</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-body">
  <nav class="topbar">
    <div class="brand">SIPOMA</div>
    <div class="nav-right"><a href="dashboard.php">Home</a> | <a href="logout.php">Logout</a></div>
  </nav>
  <main class="container">
    <a href="dashboard.php" class="btn-back">← Kembali ke Dashboard</a>
    <h2>Form Pendaftaran Produk</h2>

    <?php if($msg): ?>
        <div class="note"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>

    <form method="post" class="form-card">
      <label>Nama Produk *</label>
      <input name="nama_produk" required>

      <label>Merk</label>
      <input name="merk">

      <label>NIE</label>
      <input name="nie">

      <label>Nama Pendaftar</label>
      <input name="pendaftar">

      <label>Komposisi (detail)</label>
      <textarea name="komposisi" rows="5"></textarea>

      <button class="btn" type="submit">Daftarkan</button>
    </form>
  </main>
</body>
</html>
