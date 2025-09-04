<?php
include 'header.php';
include 'navbar.php';
// Koneksi ke database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "pac"; // ganti sesuai nama database Anda

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
  die("Koneksi gagal: " . mysqli_connect_error());
}

// Ambil id berita dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ambil data detail berita
$query = "SELECT judul, caption, gambar FROM berita WHERE id_berita = $id LIMIT 1";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

if ($row):
?>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm">
        <?php if (!empty($row['gambar'])): ?>
          <img src="uploads/<?php echo htmlspecialchars($row['gambar']); ?>" class="card-img-top mb-3" alt="Gambar Berita" style="max-height:350px;object-fit:cover;">
        <?php endif; ?>
        <div class="card-body">
          <h2 class="card-title text-success mb-3"><?php echo htmlspecialchars($row['judul']); ?></h2>
          <p class="card-text" style="font-size:1.15rem;"><?php echo nl2br(htmlspecialchars($row['caption'])); ?></p>
          <a href="index.php?page=berita" class="btn btn-outline-success mt-3">Kembali ke Berita</a>
        </div>
      </div>
    </div>
  </div>
</div>
<?php
else:
  echo '<div class="container py-5"><div class="alert alert-warning">Berita tidak ditemukan.</div></div>';
endif;

mysqli_close($conn);
?>