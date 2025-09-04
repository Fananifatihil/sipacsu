<?php
session_start();
$error = '';
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username']);
  $password = trim($_POST['password']);
  $level    = $_POST['level']; // admin atau pengguna

  // Cek login
  $sql = "SELECT * FROM users WHERE username='$username' AND password='$password' AND level='$level' LIMIT 1";
  $result = mysqli_query($conn, $sql);
  if (mysqli_num_rows($result) == 1) {
    $_SESSION['username'] = $username;
    $_SESSION['level'] = $level;
    if ($level === 'admin') {
      header("Location: admin/dashboard.php");
    } else {
      header("Location: dashboard.php");
    }
    exit;
  } else {
    $error = "Username, password, atau level salah!";
  }
  mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h3 class="mb-4 text-success text-center">Login</h3>
          <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
          <?php endif; ?>
          <form method="post" action="">
            <div class="mb-3">
              <label for="username" class="form-label">Username</label>
              <input type="text" class="form-control" id="username" name="username" required autofocus>
            </div>
            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="mb-3">
              <label for="level" class="form-label">Login Sebagai</label>
              <select class="form-select" id="level" name="level" required>
                <option value="admin">Admin</option>
                <option value="pengguna">Pengguna</option>
              </select>
            </div>
            <button type="submit" class="btn btn-success w-100">Login</button>
          </form>
          <div class="mt-3 text-center">
            Belum punya akun? <a href="regrister.php" class="text-success">Daftar di sini</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>