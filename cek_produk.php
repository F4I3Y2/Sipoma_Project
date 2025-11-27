<?php
session_start();
if(!isset($_SESSION['username'])){ header("Location: login.php?msg=Belum login"); exit; }
require "koneksi.php";

$blacklist = ["mercury", "merkuri", "hydroquinone", "rhodenol", "steroid", "resorsinol"]; // (Disingkat biar pendek, isi sesuai file asli Anda)
$ditemukan = []; $hasil = ""; $status = "";

if(isset($_POST['cek'])){
    $namaProduk = htmlspecialchars($_POST['nama_produk']);
    $komposisiInput = strtolower($_POST['komposisi']);
    foreach($blacklist as $item){ if(strpos($komposisiInput, $item) !== false){ $ditemukan[] = $item; } }
    
    if(count($ditemukan) > 0){
        $hasil = "❌ Produk TIDAK LAYAK digunakan!"; $status = "danger";
    } else {
        $hasil = "✅ Produk aman digunakan."; $status = "success";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Cek Produk - SIPOMA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-body">

    <div class="cek-container">
        <a href="dashboard.php" class="btn-minimal">← Kembali ke Dashboard</a>

        <h2>Cek Kelayakan Produk</h2>
        <p style="color:var(--text-muted); margin-bottom:20px; font-size:14px;">Masukkan komposisi produk untuk mendeteksi bahan berbahaya.</p>

        <form method="POST">
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" placeholder="Contoh: Cream Pemutih X" required>

            <label>Komposisi / Bahan Produk</label>
            <textarea name="komposisi" placeholder="Salin dan tempel daftar komposisi lengkap di sini..." required></textarea>

            <button type="submit" name="cek" class="btn-primary">Periksa Sekarang</button>
        </form>

        <?php if($hasil !== ""): ?>
        <div class="hasil-box <?= $status ?>">
            <h3 style="margin-bottom:10px;"><?= $hasil ?></h3>
            <?php if($status == "danger"): ?>
                <p>Terdeteksi bahan berbahaya: <b style="color:#fff; text-decoration:underline;"><?= implode(", ", $ditemukan) ?></b></p>
            <?php else: ?>
                <p>Tidak ditemukan bahan berbahaya dari database blacklist kami.</p>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>

</body>
</html>