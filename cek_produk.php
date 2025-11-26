<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php?msg=Belum login");
    exit;
}

require "koneksi.php";

// list bahan berbahaya (Kamu bisa tambah lagi)
$blacklist = [
    // Bahan berbahaya dilarang total
    "mercury", "merkuri", "hydroquinone", "rhodenol", "rhododendrol",
    "tretinoin", "clindamycin", "betamethasone", "triamcinolone",
    "neomycin", "lead acetate", "formalin", "borax", "phenolphthalein",
    "benzene", "steroid", "resorsinol", "kojic acid >1%", "zinc oxide non food grade"
];

$overdose = [
    "niacinamide" => 10,
    "vitamin c" => 20,
    "retinol" => 1,
    "aha" => 10,
    "bha" => 2,
    "salicylic acid" => 2,
    "glycolic acid" => 10,
    "lactic acid" => 10,
    "essential oil" => 1,
    "hyaluronic acid" => 2,
    "panthenol" => 5
];


$hasil = "";
$status = "";

if(isset($_POST['cek'])){
    $namaProduk = strtolower($_POST['nama_produk']);
    $komposisi = strtolower($_POST['komposisi']);

    $ditemukan = [];

    foreach($blacklist as $bahan){
        if(strpos($komposisi, $bahan) !== false){
            $ditemukan[] = $bahan;
        }
    }

    if(count($ditemukan) > 0){
        $hasil = "❌ Produk TIDAK LAYAK digunakan!";
        $status = "danger";
    } else {
        $hasil = "✅ Produk aman digunakan.";
        $status = "success";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Cek Produk</title>
</head>

<body class="dashboard-bg">
    <a href="dashboard.php" class="btn-back">← Kembali ke Dashboard</a>
    <div class="cek-container">
        <h2>Cek Kelayakan Produk</h2>

        <form method="POST">
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" placeholder="Masukkan nama produk..." required>

            <label>Komposisi / Bahan Produk</label>
            <textarea name="komposisi" placeholder="Masukkan komposisi lengkap..." required></textarea>

            <button type="submit" name="cek" class="btn-primary">Periksa Produk</button>
        </form>

        <?php if($hasil !== ""): ?>
        <div class="hasil-box <?= $status ?>">
            <h3><?= $hasil ?></h3>

            <?php if($status == "danger"): ?>
                <p>Bahan berbahaya ditemukan: <b><?= implode(", ", $ditemukan) ?></b></p>
            <?php else: ?>
                <p>Apakah produk ini sudah terdaftar di SIPOMA?</p>

                <a href="daftar_produk.php" class="btn-secondary">Daftarkan Produk</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
