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

// Ambil data berita dari tabel 'berita'
$query = "SELECT id_berita, judul, caption, gambar FROM berita ORDER BY id_berita DESC";
$result = mysqli_query($conn, $query);

echo '<div class="container py-4">';
echo '<h2 class="mb-4 fw-bold text-success text-center">Berita Terbaru</h2>';
echo '<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">';
if (mysqli_num_rows($result) > 0) {
  while ($row = mysqli_fetch_assoc($result)) {
    ?>
    <div class="col">
      <div class="card h-100 shadow-sm border-0">
        <?php if (!empty($row['gambar'])): ?>
          <img src="uploads/<?php echo htmlspecialchars($row['gambar']); ?>" class="card-img-top" alt="Gambar Berita" style="height:220px;object-fit:cover;">
        <?php else: ?>
          <img src="img/no-image.jpg" class="card-img-top" alt="No Image" style="height:220px;object-fit:cover;">
        <?php endif; ?>
        <div class="card-body d-flex flex-column">
          <h5 class="card-title text-success"><?php echo htmlspecialchars($row['judul']); ?></h5>
          <p class="card-text flex-grow-1"><?php echo htmlspecialchars(substr($row['caption'], 0, 120)); ?>...</p>
          <a href="detail_berita.php?id=<?php echo $row['id_berita']; ?>" class="btn btn-outline-success mt-auto">Baca Selengkapnya</a>
        </div>
        <div class="card-footer bg-white border-0 text-end small text-muted">
          <?php 
            // Tampilkan tanggal dari database jika ada, jika tidak tampilkan tanggal hari ini
            echo !empty($row['tanggal']) ? date('d M Y', strtotime($row['tanggal'])) : date('d M Y');
          ?>
        </div>
      </div>
    </div>
    <?php
  }
} else {
  echo "<div class='col'><div class='alert alert-info'>Belum ada berita.</div></div>";
}
echo '</div>';
echo '</div>';

mysqli_close($conn);
?>