<?php
session_start();
require 'koneksi.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php?need=1"); exit; }

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $nama_produk = $_POST['nama_produk'];
    $nama_perusahaan = $_POST['nama_perusahaan'];
    $nie = $_POST['nie'];
    $jenis_produk = $_POST['jenis_produk'];
    $pendaftar = $_POST['nama_pendaftar'];
    $komposisi = $_POST['komposisi'];
    
    $conn->query("INSERT INTO produk (user_id, nama_produk, nama_perusahaan, nie, jenis_produk, pendaftar, komposisi) VALUES ('$user_id', '$nama_produk', '$nama_perusahaan', '$nie', '$jenis_produk', '$pendaftar', '$komposisi')");
    $msg = "Produk berhasil diajukan! Menunggu persetujuan admin.";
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

  <div class="container" style="max-width:800px;"> <a href="dashboard.php" class="btn-minimal">← Kembali ke Dashboard</a>

    <div class="form-card">
        <h2>Form Pendaftaran Produk</h2>
        <?php if($msg): ?><div class="hasil-box success" style="margin-bottom:20px; padding:10px;"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>

        <form method="post">
          <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
              <div>
                  <label>Nama Produk *</label>
                  <input name="nama_produk" required placeholder="Nama Produk">
              </div>
              <div>
                  <label>Nama Perusahaan</label>
                  <input name="nama_perusahaan" placeholder="PT / CV ...">
              </div>
          </div>

          <label>Nomor Izin Edar (NIE)</label>
          <input name="nie" placeholder="Contoh: NA1820...">
          
          <label>Jenis Produk *</label>
          <select name="jenis_produk" required>
              <option value="">-- Pilih Jenis Produk --</option>
              <option value="Obat">Obat</option>
              <option value="Obat Tradisional">Obat Tradisional</option>
              <option value="Suplemen Kesehatan">Suplemen Kesehatan</option>
              <option value="Kosmetik">Kosmetik</option>
              <option value="Pangan Olahan">Pangan Olahan</option>
              <option value="Obat Kuasi">Obat Kuasi</option>
          </select>

          <label>Nama Pendaftar</label>
          <input name="nama_pendaftar" placeholder="Nama Anda">

          <label>Komposisi (Detail) *</label>
          <textarea name="komposisi" required placeholder="Sebutkan kandungan bahan..."></textarea>

          <button class="btn-primary" type="submit">Ajukan Pendaftaran</button>
        </form>
    </div>
  </div>

</body>
</html>