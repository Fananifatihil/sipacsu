<?php
// Koneksi ke database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "pac"; // ganti sesuai nama database Anda

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
  die("Koneksi gagal: " . mysqli_connect_error());
}

$pesan = '';

// Proses simpan data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $judul     = mysqli_real_escape_string($conn, $_POST['judul']);
  $tanggal   = mysqli_real_escape_string($conn, $_POST['tanggal']);
  $lokasi    = mysqli_real_escape_string($conn, $_POST['lokasi']);
  $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

  $sql = "INSERT INTO agenda (judul, tanggal, lokasi, deskripsi) VALUES ('$judul', '$tanggal', '$lokasi', '$deskripsi')";
  if (mysqli_query($conn, $sql)) {
    $pesan = "<div class='alert alert-success'>Agenda berhasil ditambahkan.</div>";
  } else {
    $pesan = "<div class='alert alert-danger'>Gagal menambah agenda: " . mysqli_error($conn) . "</div>";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Input Agenda</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h2 class="mb-4 text-success">Input Agenda Baru</h2>
  <?php if ($pesan) echo $pesan; ?>
  <form method="post" action="">
    <div class="mb-3">
      <label for="judul" class="form-label">Judul Agenda</label>
      <input type="text" class="form-control" id="judul" name="judul" required>
    </div>
    <div class="mb-3">
      <label for="tanggal" class="form-label">Tanggal</label>
      <input type="date" class="form-control" id="tanggal" name="tanggal" required>
    </div>
    <div class="mb-3">
      <label for="lokasi" class="form-label">Lokasi</label>
      <input type="text" class="form-control" id="lokasi" name="lokasi" required>
    </div>
    <div class="mb-3">
      <label for="deskripsi" class="form-label">Deskripsi</label>
      <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required></textarea>
    </div>
    <button type="submit" class="btn btn-success">Simpan Agenda</button>
  </form>
  <a href="dashboard.php" class="btn btn-outline-success">kembali ke dashboard admin</a>
</div>
</body>
</html>

<?php
mysqli_close($conn);
?>
