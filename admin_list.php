<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php?forbidden=1");
    exit;
}

if (isset($_GET['setujui'])) { $id = intval($_GET['setujui']); $conn->query("UPDATE produk SET status='approved' WHERE id=$id"); }
if (isset($_GET['tolak'])) { $id = intval($_GET['tolak']); $conn->query("UPDATE produk SET status='rejected' WHERE id=$id"); }
if (isset($_GET['hapus'])) { $id = intval($_GET['hapus']); $conn->query("DELETE FROM produk WHERE id=$id"); }

$data = $conn->query("SELECT * FROM produk ORDER BY id DESC");
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin Panel - SIPOMA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-body">

<nav class="topbar">
    <div class="brand">ADMIN PANEL</div>
    
    <div class="nav-right">
        <a href="dashboard.php" class="btn small secondary">Ke Dashboard User</a>
        <a href="logout.php" class="btn small danger">Logout</a>
    </div>
</nav>

<main class="container">
    <h2>Manajemen Produk</h2>

    <div class="search-card" style="padding:0; background:transparent; border:none; box-shadow:none;">
        <table class="tabel-produk">
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Perusahaan</th>
                <th>Jenis</th>
                <th>Status</th>
                <th style="width: 200px;">Aksi</th>
            </tr>

            <?php while($row = $data->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                <td><?= htmlspecialchars($row['nama_perusahaan'] ?? '-') ?></td>
                <td><?= htmlspecialchars($row['jenis_produk'] ?? '-') ?></td>
                <td>
                    <?php if ($row['status'] == 'pending'): ?>
                        <span style="color:#fbbf24;font-weight:bold;">Pending</span>
                    <?php elseif ($row['status'] == 'approved'): ?>
                        <span style="color:#4ade80;font-weight:bold;">Disetujui</span>
                    <?php else: ?>
                        <span style="color:#f87171;font-weight:bold;">Ditolak</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($row['status'] == 'pending'): ?>
                        <a href="?setujui=<?= $row['id'] ?>" class="btn small btn-primary">Setuju</a>
                        <a href="?tolak=<?= $row['id'] ?>" class="btn small danger">Tolak</a>
                    <?php endif; ?>
                    <a href="?hapus=<?= $row['id'] ?>" class="btn small danger" onclick="return confirm('Hapus?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</main>
</body>
</html>