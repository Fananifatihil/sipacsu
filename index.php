<?php
include 'koneksi.php'; // <-- Tambahkan koneksi database
include 'header.php';
include 'navbar.php';

// Tentukan konten berdasarkan parameter 'page'
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

switch ($page) {
  case 'berita':
    include 'berita.php';
    break;
  case 'informasi':
    include 'informasi.php';
    break;
  case 'agenda':
    include 'agenda.php';
    break;
  case 'kontak':
    include 'kontak.php';
    break;
  case 'selengkapnya':
    include 'detail_berita.php';
    break;
  case 'search':
    // Ambil parameter pencarian
    $q = isset($_GET['id_berita']) ? trim($_GET['id_berita']) : '';
    $q_esc = mysqli_real_escape_string($conn, $q); // <-- Perbaikan di sini

    echo '<div class="container py-4">';
    echo '<h2 class="mb-4 fw-bold text-success text-center">Hasil Pencarian: ' . htmlspecialchars($q) . '</h2>';

    // Cari di berita
    $sql_berita = "SELECT id_berita, judul, caption, gambar 
                   FROM berita 
                   WHERE judul LIKE '%$q_esc%' OR caption LIKE '%$q_esc%' 
                   ORDER BY id_berita DESC";
    $result_berita = mysqli_query($conn, $sql_berita);
    if (mysqli_num_rows($result_berita) > 0) {
      echo '<h4 class="text-success">Berita</h4><div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">';
      while ($row = mysqli_fetch_assoc($result_berita)) { ?>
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
          </div>
        </div>
      <?php }
      echo '</div>';
    } else {
      echo "<div class='alert alert-info'>Tidak ditemukan berita yang sesuai.</div>";
    }

    // Cari di informasi
    $sql_info = "SELECT id_informasi, judul, isi 
                 FROM informasi 
                 WHERE judul LIKE '%$q_esc%' OR isi LIKE '%$q_esc%' 
                 ORDER BY id_informasi DESC";
    $result_info = mysqli_query($conn, $sql_info);
    if (mysqli_num_rows($result_info) > 0) {
      echo '<h4 class="text-success mt-4">Informasi</h4><div class="list-group">';
      while ($row = mysqli_fetch_assoc($result_info)) { ?>
        <a href="detail_informasi.php?id=<?php echo $row['id_informasi']; ?>" class="list-group-item list-group-item-action">
          <strong><?php echo htmlspecialchars($row['judul']); ?></strong><br>
          <span><?php echo htmlspecialchars(substr($row['isi'], 0, 120)); ?>...</span>
        </a>
      <?php }
      echo '</div>';
    } else {
      echo "<div class='alert alert-info'>Tidak ditemukan informasi yang sesuai.</div>";
    }

    // cari di agenda
    $sql_agenda = "SELECT id_agenda, judul, tanggal, lokasi 
                   FROM agenda 
                   WHERE judul LIKE '%$q_esc%' OR lokasi LIKE '%$q_esc%' 
                   ORDER BY id_agenda DESC";
    $result_agenda = mysqli_query($conn, $sql_agenda);
    if (mysqli_num_rows($result_agenda) > 0) {
      echo '<h4 class="text-success mt-4">Agenda</h4><div class="list-group">';
      while ($row = mysqli_fetch_assoc($result_agenda)) { ?>
        <a href="detail_agenda.php?id=<?php echo $row['id_agenda']; ?>" class="list-group-item list-group-item-action">
          <strong><?php echo htmlspecialchars($row['judul']); ?></strong><br>
          <span><?php echo htmlspecialchars($row['tanggal']); ?> - <?php echo htmlspecialchars($row['lokasi']); ?></span>
        </a>
      <?php }
      echo '</div>';
    } else {
      echo "<div class='alert alert-info'>Tidak ditemukan agenda yang sesuai.</div>";
    }

    mysqli_close($conn);
    exit;

  default:
    include 'beranda.php';
    break;
}
?>
