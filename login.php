<?php
session_start();
require 'koneksi.php';

$message = "";

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $passwordInput = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

    if (mysqli_num_rows($query) == 1) {

        $data = mysqli_fetch_assoc($query);
        $hashedPassword = $data['password'];

        if (password_verify($passwordInput, $hashedPassword)) {

            $_SESSION['logged_in'] = true;
            $_SESSION['user_id']  = $data['id'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['email']    = $data['email'];
            $_SESSION['role']     = $data['role'];

            if ($data['role'] == 'admin') {
                header("Location: admin_list.php");
                exit();
            } else {
                header("Location: dashboard.php");
                exit();
            }

        } else {
            $message = "Password salah!";
        }

    } else {
        $message = "Username tidak ditemukan!";
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login - SIPOMA</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="bg-login">
  <div class="card auth-card">
    <h1>Sign in</h1>

    <?php if($message): ?>
    <div class="alert"><?= $message ?></div>
    <?php endif; ?>

    <form method="post">
      <label>Username</label>
      <input name="username" required>

      <label>Password</label>
      <input name="password" type="password" required>

      <button class="btn-primary" type="submit" name="login">Continue</button>
    </form>

    <p>Belum punya akun? <a href="register.php">Register</a></p>
  </div>
</body>
</html>
