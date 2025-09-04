<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['level'] !== 'admin') {
  header("Location: ../login.php");
  exit;
}
$host = "localhost";
$user = "root";
$pass = "";
$db   = "pac";
$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
  die("Koneksi gagal: " . mysqli_connect_error());
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$pesan = '';

// Ambil data berita sebelum proses POST
$sql = "SELECT * FROM berita WHERE id_berita=$id LIMIT 1";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $judul   = mysqli_real_escape_string($conn, $_POST['judul']);
  $caption = mysqli_real_escape_string($conn, $_POST['caption']);

  $gambar = $data ? $data['gambar'] : ''; // default gambar lama
  if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
    $target_dir = "../uploads/";
    // Pastikan folder uploads ada
    if (!is_dir($target_dir)) {
      mkdir($target_dir, 0777, true);
    }
    $target_file = $target_dir . basename($_FILES["gambar"]["name"]);
    if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
      $gambar = $_FILES["gambar"]["name"];
    } else {
      $pesan = "<div class='alert alert-danger'>Gagal upload gambar.</div>";
    }
  }

  $sql = "UPDATE berita SET judul='$judul', caption='$caption', gambar='$gambar' WHERE id_berita=$id";
  if (mysqli_query($conn, $sql)) {
    $pesan = "<div class='alert alert-success'>Berita berhasil diupdate.</div>";
    // Refresh data setelah update
    $result = mysqli_query($conn, "SELECT * FROM berita WHERE id_berita=$id LIMIT 1");
    $data = mysqli_fetch_assoc($result);
  } else {
    $pesan = "<div class='alert alert-danger'>Gagal update berita: " . mysqli_error($conn) . "</div>";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Berita</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h2 class="mb-4 text-success">Edit Berita</h2>
  <?php if ($pesan) echo $pesan; ?>
  <form method="post" action="" enctype="multipart/form-data">
    <div class="mb-3">
      <label for="judul" class="form-label">Judul Berita</label>
      <input type="text" class="form-control" id="judul" name="judul" required value="<?php echo htmlspecialchars($data['judul'] ?? ''); ?>">
    </div>
    <div class="mb-3">
      <label for="caption" class="form-label">Caption</label>
      <input type="text" class="form-control" id="caption" name="caption" required value="<?php echo htmlspecialchars($data['caption'] ?? ''); ?>">
    </div>
    <div class="mb-3">
      <label for="gambar" class="form-label">Gambar Berita</label>
      <?php if (!empty($data['gambar'])): ?>
        <div class="mb-2">
          <img src="../uploads/<?php echo htmlspecialchars($data['gambar']); ?>" alt="Gambar Berita" style="max-width:200px;">
        </div>
      <?php endif; ?>
      <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
      <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar.</small>
    </div>
    <button type="submit" class="btn btn-success">Update Berita</button>
  </form>
  <a href="kelola_berita.php" class="btn btn-outline-success mt-3">Kembali ke Kelola Berita</a>
</div>
</body>
</html>
<?php
mysqli_close($conn);
?>
