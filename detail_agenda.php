<?php
include 'header.php';
include 'navbar.php';
require 'koneksi.php';

// Ambil id berita dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ambil data detail berita
$query = "SELECT judul, tanggal, lokasi, deskripsi FROM agenda WHERE id_agenda = $id LIMIT 1";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

if ($row):
?>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <h2 class="card-title text-success mb-3"><?php echo htmlspecialchars($row['judul']); ?></h2>
          <p class="card-text" style="font-size:1.15rem;"><?php echo nl2br(htmlspecialchars($row['deskripsi'])); ?></p>
          <a href="index.php?page=agenda" class="btn btn-outline-success mt-3">Kembali ke Agenda</a>
        </div>
      </div>
    </div>
  </div>
</div>
<?php
else:
  echo '<div class="container py-5"><div class="alert alert-warning">Agenda tidak ditemukan.</div></div>';
endif;

mysqli_close($conn);
?>