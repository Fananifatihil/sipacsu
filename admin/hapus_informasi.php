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
if ($id > 0) {
  $sql = "DELETE FROM informasi WHERE id_informasi=$id";
  mysqli_query($conn, $sql);
}
mysqli_close($conn);
header("Location: kelola_informasi.php");
exit;
?>
