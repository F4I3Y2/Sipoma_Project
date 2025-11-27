<?php
session_start();
require 'koneksi.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $nama_pt = trim($_POST['nama_pt']);
    $no_telp = trim($_POST['no_telp']);

    if (!$username || !$email || !$password) {
        $msg = "Lengkapi semua field wajib.";
    } else {
        // cek duplicate
        $stmt = $conn->prepare("SELECT id FROM users WHERE username=? OR email=? LIMIT 1");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $msg = "Username atau email sudah terpakai.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $conn->prepare("INSERT INTO users (username,email,password,nama_pt,no_telp) VALUES (?,?,?,?,?)");
            $ins->bind_param("sssss", $username, $email, $hash, $nama_pt, $no_telp);
            if ($ins->execute()) {
                $_SESSION['user_id'] = $ins->insert_id;
                $_SESSION['username'] = $username;
                $_SESSION['role'] = 'user';
                header("Location: login.php");
                exit;
            } else {
                $msg = "Gagal mendaftar. Coba lagi.";
            }
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register - SIPOMA</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="bg-login">
  <div class="card auth-card">
    <h1>Register</h1>
    <?php if($msg): ?><div class="alert"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
    <form method="post">
      <label>Username*</label>
      <input name="username" required>
      <label>Email*</label>
      <input name="email" type="email" required>
      <label>Password*</label>
      <input name="password" type="password" required>
      <label>Nama Perusahaan (pt)</label>
      <input name="nama_pt">
      <label>No Telp</label>
      <input name="no_telp">
      <button type="submit" class="btn-primary">Register</button>
    </form>
    <p>Sudah punya akun? <a href="login.php">Login</a></p>
  </div>
</body>
</html>
