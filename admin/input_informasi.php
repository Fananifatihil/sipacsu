<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "pac";
$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
  die("Koneksi gagal: " . mysqli_connect_error());
}

$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $judul   = mysqli_real_escape_string($conn, $_POST['judul']);
  $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
  $isi     = mysqli_real_escape_string($conn, $_POST['isi']);

  $sql = "INSERT INTO informasi (judul, tanggal, isi) VALUES ('$judul', '$tanggal', '$isi')";
  if (mysqli_query($conn, $sql)) {
    $pesan = "<div class='alert alert-success'>Informasi berhasil ditambahkan.</div>";
  } else {
    $pesan = "<div class='alert alert-danger'>Gagal menambah informasi: " . mysqli_error($conn) . "</div>";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Input Informasi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h2 class="mb-4 text-success">Input Informasi Baru</h2>
  <?php if ($pesan) echo $pesan; ?>
  <form method="post" action="">
    <div class="mb-3">
      <label for="judul" class="form-label">Judul Informasi</label>
      <input type="text" class="form-control" id="judul" name="judul" required>
    </div>
    <div class="mb-3">
      <label for="tanggal" class="form-label">Tanggal</label>
      <input type="date" class="form-control" id="tanggal" name="tanggal" required>
    </div>
    <div class="mb-3">
      <label for="isi" class="form-label">Isi Informasi</label>
      <textarea class="form-control" id="isi" name="isi" rows="4" required></textarea>
    </div>
    <button type="submit" class="btn btn-success">Simpan Informasi</button>
  </form>
  <a href="dashboard.php" class="btn btn-outline-success mt-3">Kembali ke Dashboard</a>
</div>
</body>
</html>
<?php
mysqli_close($conn);
?>