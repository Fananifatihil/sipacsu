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
$sql = "SELECT id_agenda, judul, tanggal, lokasi FROM agenda ORDER BY tanggal DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Agenda</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h2 class="mb-4 text-success">Daftar Agenda</h2>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Judul</th>
        <th>Tanggal</th>
        <th>Lokasi</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
      <tr>
        <td><?php echo htmlspecialchars($row['judul']); ?></td>
        <td><?php echo htmlspecialchars($row['tanggal']); ?></td>
        <td><?php echo htmlspecialchars($row['lokasi']); ?></td>
        <td>
          <a href="edit_agenda.php?id=<?php echo $row['id_agenda']; ?>" class="btn btn-warning btn-sm">Edit</a>
          <a href="hapus_agenda.php?id=<?php echo $row['id_agenda']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus agenda?')">Hapus</a>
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
