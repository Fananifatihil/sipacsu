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
$sql = "SELECT id_informasi, judul, tanggal FROM informasi ORDER BY tanggal DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Informasi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h2 class="mb-4 text-success">Daftar Informasi</h2>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Judul</th>
        <th>Tanggal</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
      <tr>
        <td><?php echo htmlspecialchars($row['judul']); ?></td>
        <td><?php echo htmlspecialchars($row['tanggal']); ?></td>
        <td>
          <a href="edit_informasi.php?id=<?php echo $row['id_informasi']; ?>" class="btn btn-warning btn-sm">Edit</a>
          <a href="hapus_informasi.php?id=<?php echo $row['id_informasi']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus informasi?')">Hapus</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
  <a href="dashboard.php" class="btn btn-outline-success mt-3">Kembali ke Dashboard</a>
</div>
</body>
</html>
<?php
mysqli_close($conn);
?>
