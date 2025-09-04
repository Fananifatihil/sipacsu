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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $judul   = mysqli_real_escape_string($conn, $_POST['judul']);
  $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
  $isi     = mysqli_real_escape_string($conn, $_POST['isi']);
  $sql = "UPDATE informasi SET judul='$judul', tanggal='$tanggal', isi='$isi' WHERE id_informasi=$id";
  if (mysqli_query($conn, $sql)) {
    $pesan = "<div class='alert alert-success'>Informasi berhasil diupdate.</div>";
  } else {
    $pesan = "<div class='alert alert-danger'>Gagal update informasi: " . mysqli_error($conn) . "</div>";
  }
}

$sql = "SELECT * FROM informasi WHERE id_informasi=$id LIMIT 1";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Informasi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h2 class="mb-4 text-success">Edit Informasi</h2>
  <?php if ($pesan) echo $pesan; ?>
  <form method="post" action="">
    <div class="mb-3">
      <label for="judul" class="form-label">Judul Informasi</label>
      <input type="text" class="form-control" id="judul" name="judul" required value="<?php echo htmlspecialchars($data['judul']); ?>">
    </div>
    <div class="mb-3">
      <label for="tanggal" class="form-label">Tanggal</label>
      <input type="date" class="form-control" id="tanggal" name="tanggal" required value="<?php echo htmlspecialchars($data['tanggal']); ?>">
    </div>
    <div class="mb-3">
      <label for="isi" class="form-label">Isi Informasi</label>
      <textarea class="form-control" id="isi" name="isi" rows="4" required><?php echo htmlspecialchars($data['isi']); ?></textarea>
    </div>
    <button type="submit" class="btn btn-success">Update Informasi</button>
  </form>
  <a href="kelola_informasi.php" class="btn btn-outline-success mt-3">Kembali ke Kelola Informasi</a>
</div>
</body>
</html>
<?php
mysqli_close($conn);
?>
