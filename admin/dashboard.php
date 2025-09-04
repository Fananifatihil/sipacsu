<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['level'] !== 'admin') {
  header("Location: ../login.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h2 class="mb-4 text-success text-center">Dashboard Admin</h2>
  <div class="row g-4 justify-content-center">
    <div class="col-md-3">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body text-center">
          <h5 class="card-title">Kelola Berita</h5>
          <p class="card-text">Tambah, edit, dan hapus berita terbaru NU Sumobito.</p>
          <a href="input.php" class="btn btn-success">Input Berita</a>
          <a href="kelola_berita.php" class="btn btn-outline-success mt-2">Kelola Berita</a>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body text-center">
          <h5 class="card-title">Kelola Agenda</h5>
          <p class="card-text">Tambah, edit, dan hapus agenda kegiatan NU Sumobito.</p>
          <a href="input_agenda.php" class="btn btn-success">Input Agenda</a>
          <a href="kelola_agenda.php" class="btn btn-outline-success mt-2">Kelola Agenda</a>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body text-center">
          <h5 class="card-title">Kelola Informasi</h5>
          <p class="card-text">Tambah, edit, dan hapus informasi penting NU Sumobito.</p>
          <a href="input_informasi.php" class="btn btn-success">Input Informasi</a>
          <a href="kelola_informasi.php" class="btn btn-outline-success mt-2">Kelola Informasi</a>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body text-center">
          <h5 class="card-title">Kelola Pengguna</h5>
          <p class="card-text">Lihat dan kelola data pengguna website.</p>
          <a href="users.php" class="btn btn-success">Data Pengguna</a>
        </div>
      </div>
    </div>
  </div>
  <div class="mt-5 text-center">
    <a href="../index.php" class="btn btn-outline-success">Kembali ke Beranda</a>
    <a href="../logout.php" class="btn btn-danger ms-2">Logout</a>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>