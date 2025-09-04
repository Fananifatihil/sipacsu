<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "pac";
$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
  die("Koneksi gagal: " . mysqli_connect_error());
}
$sql = "SELECT judul, tanggal, isi FROM informasi ORDER BY tanggal DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Informasi NU Sumobito</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h2 class="mb-4 text-success text-center">Informasi NU Sumobito</h2>
  <?php while ($row = mysqli_fetch_assoc($result)): ?>
    <div class="card mb-4">
      <div class="card-body">
        <h5 class="card-title"><?php echo htmlspecialchars($row['judul']); ?></h5>
        <h6 class="card-subtitle mb-2 text-muted"><?php echo htmlspecialchars($row['tanggal']); ?></h6>
        <p class="card-text"><?php echo nl2br(htmlspecialchars($row['isi'])); ?></p>
      </div>
    </div>
  <?php endwhile; ?>
</div>
</body>
</html>
<?php
mysqli_close($conn);
?>
