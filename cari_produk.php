<?php 
session_start();
require "koneksi.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php?need=1");
    exit;
}

$q = "";
$hasil = [];
if (isset($_GET['q']) && $_GET['q'] !== "") {
    $q = mysqli_real_escape_string($conn, $_GET['q']);

    $sql = $conn->query("
    SELECT * FROM produk 
    WHERE 
        nama_produk LIKE '%$q%' 
        OR merk LIKE '%$q%' 
        OR komposisi LIKE '%$q%' 
        OR pendaftar LIKE '%$q%'
        OR nie LIKE '%$q%'
");


    while($row = $sql->fetch_assoc()) {
        $hasil[] = $row;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cari Produk – SIPOMA</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="dashboard-bg">

    <a href="dashboard.php" class="btn-back">← Kembali ke Dashboard</a>

    <div class="cek-container">
        <h2>Pencarian Produk</h2>

        <form method="GET" action="">
            <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" 
                   placeholder="Cari nama produk, merk, NIE, atau komposisi..." required>
            <button type="submit" class="btn-primary">Cari Produk</button>
        </form>

        <?php if(isset($_GET['q'])): ?>
            <h3 style="margin-top:25px;">Hasil Pencarian untuk: <b><?= htmlspecialchars($q) ?></b></h3>

            <?php if(count($hasil) === 0): ?>
                <div class="hasil-box danger">
                    <p>❌ Produk tidak ditemukan dalam database SIPOMA.</p>
                </div>
            <?php else: ?>

                <table class="tabel-produk">
                    <tr>
                        <th>Nama Produk</th>
                        <th>Merk</th>
                        <th>NIE</th>
                        <th>Status</th>
                        <th>Komposisi</th>
                    </tr>

                    <?php foreach($hasil as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['nama_produk']) ?></td>
                            <td><?= htmlspecialchars($p['merk']) ?></td>
                            <td><?= htmlspecialchars($p['nie']) ?></td>
                            <td><?= ucfirst($p['status']) ?></td>
                            <td><?= htmlspecialchars($p['komposisi']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>

            <?php endif; ?>
        <?php endif; ?>
    </div>

</body>
</html>
