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

// Proses simpan data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $judul   = mysqli_real_escape_string($conn, $_POST['judul']);
  $caption = mysqli_real_escape_string($conn, $_POST['caption']);

  // Upload gambar
  $gambar = '';
  if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
    $target_dir = "img/berita/";
    if (!is_dir($target_dir)) {
      mkdir($target_dir, 0777, true);
    }
    $nama_file = basename($_FILES["gambar"]["name"]);
    $target_file = $target_dir . time() . "_" . $nama_file;
    if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
      $gambar = $target_file;
    }
  }

  $sql = "INSERT INTO berita (judul, caption, gambar) VALUES ('$judul', '$caption', '$gambar')";
  if (mysqli_query($conn, $sql)) {
    echo "<div class='alert alert-success'>Berita berhasil ditambahkan.</div>";
  } else {
    echo "<div class='alert alert-danger'>Gagal menambah berita: " . mysqli_error($conn) . "</div>";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Input Berita</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h2 class="mb-4 text-success">Input Berita Baru</h2>
  <form method="post" action="" enctype="multipart/form-data">
    <div class="mb-3">
      <label for="judul" class="form-label">Judul Berita</label>
      <input type="text" class="form-control" id="judul" name="judul" required>
    </div>
    <div class="mb-3">
      <label for="caption" class="form-label">Isi Berita</label>
      <textarea class="form-control" id="caption" name="caption" rows="5" required></textarea>
    </div>
    <div class="mb-3">
      <label for="gambar" class="form-label">Gambar Berita</label>
      <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
    </div>
    <button type="submit" class="btn btn-success">Simpan Berita</button>
  </form>
</div>
</body>
</html>
<?php
mysqli_close($conn);
?>