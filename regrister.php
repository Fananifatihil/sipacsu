<?php
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username']);
  $password = trim($_POST['password']);
  $level    = $_POST['level']; // admin atau pengguna

  // Koneksi ke database
  $host = "localhost";
  $user = "root";
  $pass = "";
  $db   = "pac";
  $conn = mysqli_connect($host, $user, $pass, $db);
  if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
  }

  // Cek username sudah ada
  $cek = mysqli_query($conn, "SELECT username FROM users WHERE username='$username' LIMIT 1");
  if (mysqli_num_rows($cek) > 0) {
    $error = "Username sudah digunakan!";
  } else {
    $sql = "INSERT INTO users (username, password, level) VALUES ('$username', '$password', '$level')";
    if (mysqli_query($conn, $sql)) {
      $success = "Registrasi berhasil! Silakan login.";
    } else {
      $error = "Registrasi gagal: " . mysqli_error($conn);
    }
  }
  mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Registrasi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h3 class="mb-4 text-success text-center">Registrasi Akun</h3>
          <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
          <?php endif; ?>
          <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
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
              <label for="level" class="form-label">Daftar Sebagai</label>
              <select class="form-select" id="level" name="level" required>
                <option value="pengguna">Pengguna</option>
                <option value="admin">Admin</option>
              </select>
            </div>
            <button type="submit" class="btn btn-success w-100">Daftar</button>
          </form>
          <div class="mt-3 text-center">
            Sudah punya akun? <a href="login.php" class="text-success">Login di sini</a>
          </div>
        </div>
      </div>
    </div>
  </div>