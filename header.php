<?php 
require 'koneksi.php'; 
$query = "SELECT gambar FROM berita";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Header dengan Slide Gambar NU</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .carousel-item img {
      height: 400px;
      object-fit: cover;
      width: 100%;
    }
    .carousel-caption {
      background: rgba(0,0,0,0.4);
      border-radius: 10px;
      padding: 10px 20px;
    }
    @media (max-width: 768px) {
      .carousel-item img {
        height: 220px;
      }
      .carousel-caption h1 {
        font-size: 22px;
      }
    }
  </style>
</head>
<body>

<header>
  <div id="headerCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
      <!-- Gambar statis -->
      <div class="carousel-item active">
        <img src="img/header.png" alt="Logo NU">
      </div>
      <div class="carousel-item">
        <img src="img/Masjid.jpg" alt="Masjid NU">
        <div class="carousel-caption d-none d-md-block">
          <h1>Menebar Islam Rahmatan Lil Alamin</h1>
        </div>
      </div>
      <div class="carousel-item">
        <img src="img/nu.jpg" alt="Santri NU">
        <div class="carousel-caption d-none d-md-block">
          <h1>Bersama Nahdlatul Ulama</h1>
        </div>
      </div>

      <!-- Gambar dari database -->
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="carousel-item">
          <img src="uploads/<?php echo htmlspecialchars($row['gambar']); ?>" alt="Gambar Berita">
        </div>
      <?php endwhile; ?>
    </div>

    <!-- Tombol navigasi -->
    <button class="carousel-control-prev" type="button" data-bs-target="#headerCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#headerCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>
</header>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
