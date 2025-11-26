<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php?forbidden=1");
    exit;
}

// --- AKSI ADMIN ---
if (isset($_GET['setujui'])) {
    $id = intval($_GET['setujui']);
    $conn->query("UPDATE produk SET status='approved' WHERE id=$id");
}

if (isset($_GET['tolak'])) {
    $id = intval($_GET['tolak']);
    $conn->query("UPDATE produk SET status='rejected' WHERE id=$id");
}

if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $conn->query("DELETE FROM produk WHERE id=$id");
}

// --- AMBIL DATA PRODUK ---
$data = $conn->query("SELECT * FROM produk ORDER BY id DESC");
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin Panel - Daftar Produk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-body">

<nav class="topbar">
    <div class="brand">ADMIN PANEL</div>
    <div class="nav-right">
        <a href="admin_dashboard.php" style="color:white;">Dashboard</a>
        |
        <a href="logout.php" style="color:white;">Logout</a>
    </div>
</nav>

<main class="container">
    <h2>Daftar Produk (Admin)</h2>

    <table class="tabel-produk">
        <tr>
            <th >ID</th>
            <th>Nama Produk</th>
            <th>Merk</th>
            <th>NIE</th>
            <th>Pendaftar</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php while($row = $data->fetch_assoc()): ?>
        <tr>
            <td style="color:Black"; ><?= $row['id'] ?></td>
            <td style="color:Black"; ><?= htmlspecialchars($row['nama_produk']) ?></td>
            <td style="color:Black"; ><?= htmlspecialchars($row['merk']) ?></td>
            <td style="color:Black"; ><?= htmlspecialchars($row['nie']) ?></td>
            <td style="color:Black"; ><?= htmlspecialchars($row['pendaftar']) ?></td>
            <td>
                <?php if ($row['status'] == 'pending'): ?>
                    <span style="color:orange;font-weight:bold;">Pending</span>
                <?php elseif ($row['status'] == 'approved'): ?>
                    <span style="color:green;font-weight:bold;">Disetujui</span>
                <?php else: ?>
                    <span style="color:red;font-weight:bold;">Ditolak</span>
                <?php endif; ?>
            </td>
            <td>
                <?php if ($row['status'] == 'pending'): ?>
                    <a href="?setujui=<?= $row['id'] ?>" class="btn small">Setujui</a>
                    <a href="?tolak=<?= $row['id'] ?>" class="btn small danger">Tolak</a>
                <?php endif; ?>
                <a href="?hapus=<?= $row['id'] ?>" class="btn small danger"
                   onclick="return confirm('Yakin hapus produk ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

</main>

</body>
</html>