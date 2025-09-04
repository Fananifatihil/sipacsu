<?php
// include 'header.php';
// include 'navbar.php';

// Koneksi ke database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "pac"; // ganti sesuai nama database Anda

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
  die("Koneksi gagal: " . mysqli_connect_error());
}

// Ambil data agenda dari tabel 'agenda'
$query = "SELECT id_agenda, judul, tanggal, lokasi, deskripsi FROM agenda ORDER BY tanggal DESC";
$result = mysqli_query($conn, $query);
?>

<div class="container py-5">
  <h2 class="mb-4 fw-bold text-success text-center">Agenda Kegiatan NU Sumobito</h2>
  <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
    <?php
    if (mysqli_num_rows($result) > 0) {
      while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <div class="col">
          <div class="card h-100 shadow-sm border-0">
            <div class="card-overlay" onclick="window.location.href='detail_agenda.php?id=<?= $row['id_agenda'] ?>'">
              <div class="card-body d-flex flex-column">
                <h5 class="card-title text-success"><?php echo htmlspecialchars($row['judul']); ?></h5>
                <p class="card-text mb-1"><strong>Tanggal:</strong> <?php echo date('d M Y', strtotime($row['tanggal'])); ?></p>
                <p class="card-text mb-1"><strong>Lokasi:</strong> <?php echo htmlspecialchars($row['lokasi']); ?></p>
                <p class="card-text flex-grow-1"><?php echo htmlspecialchars(substr($row['deskripsi'], 0, 100)); ?>...</p>
              </div>
            </div>
          </div>
        </div>
        <?php
      }
    } else {
      echo "<div class='col'><div class='alert alert-info'>Belum ada agenda kegiatan.</div></div>";
    }
    ?>
  </div>