<?php 
session_start();
require "koneksi.php";

if(!isset($_SESSION['user_id'])){ header("Location: login.php?need=1"); exit; }

$q = ""; $jenis = ""; $hasil = []; $search_executed = false; $title = "Pencarian Produk";

if (isset($_GET['jenis']) && $_GET['jenis'] !== "") {
    $jenis = mysqli_real_escape_string($conn, $_GET['jenis']);
    $title = "Kategori: " . htmlspecialchars($jenis);
    $search_executed = true;
    $where_clause = "jenis_produk = '$jenis'";
} elseif (isset($_GET['q']) && $_GET['q'] !== "") {
    $q = mysqli_real_escape_string($conn, $_GET['q']);
    $title = "Hasil Pencarian: " . htmlspecialchars($q);
    $search_executed = true;
    $where_clause = "nama_produk LIKE '%$q%' OR nama_perusahaan LIKE '%$q%' OR komposisi LIKE '%$q%' OR pendaftar LIKE '%$q%' OR nie LIKE '%$q%'";
}

if ($search_executed) {
    $sql = $conn->query("SELECT * FROM produk WHERE status = 'approved' AND ({$where_clause}) ORDER BY nama_produk ASC");
    while($row = $sql->fetch_assoc()) { $hasil[] = $row; }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pencarian Produk - SIPOMA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-body">

    <div class="cek-container">
        <a href="dashboard.php" class="btn-minimal">
            ← Kembali ke Dashboard
        </a>

        <h2 style="margin-top:10px;">Pencarian Produk</h2>

        <form method="GET" action="">
            <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" 
                   placeholder="Cari nama produk, Perusahaan, NIE, atau komposisi..." required>
            
            <button type="submit" class="btn-primary form-spacer-btn">Cari Produk</button>
        </form>

        <?php if($search_executed): ?>
            <h3 style="margin-top:30px; border-bottom:1px solid rgba(255,255,255,0.1); padding-bottom:10px;"><?= $title ?></h3>

            <?php if(count($hasil) === 0): ?>
                <div class="hasil-box danger" style="background: rgba(239, 68, 68, 0.2); padding:20px; border-radius:10px; margin-top:20px; color:#fca5a5;">
                    <p>❌ Tidak ada produk ditemukan.</p>
                </div>
            <?php else: ?>
                <table class="tabel-produk">
                    <tr>
                        <th>Nama Produk</th>
                        <th>Perusahaan</th> 
                        <th>NIE</th>
                        <th>Jenis</th> 
                        <th>Komposisi</th>
                    </tr>
                    <?php foreach($hasil as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['nama_produk']) ?></td>
                            <td><?= htmlspecialchars($p['nama_perusahaan'] ?? '-') ?></td> 
                            <td><?= htmlspecialchars($p['nie']) ?></td>
                            <td><span style="background:#2563eb; padding:2px 8px; border-radius:4px; font-size:11px; color:white;"><?= htmlspecialchars($p['jenis_produk'] ?? '-') ?></span></td> 
                            <td><?= htmlspecialchars($p['komposisi']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        <?php endif; ?>
    </div>

</body>
</html>